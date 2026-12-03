<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;

Route::get('/', function () {
    return redirect()->route('login');
});

// LOGIN
Route::get('/login', function () {
    if (Auth::check()) {
        return redirect()->route('aluno.inicio');
    }
    return view('auth.login');
})->name('login');

Route::post('/login', function (Request $request) {
    $credentials = $request->validate([
        'email' => 'required|email',
        'password' => 'required'
    ]);

    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();
        return redirect()->intended(route('aluno.inicio'));
    }

    return back()->withErrors([
        'email' => 'E-mail ou senha incorretos.'
    ])->onlyInput('email');
});

// CADASTRO
Route::get('/cadastro', function () {
    return view('auth.cadastro');
})->name('cadastro');

Route::post('/cadastro', function (Request $request) {
    $dados = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|max:255|unique:users,email',
        'password' => 'required|min:6|confirmed'
    ], [
        'password.confirmed' => 'As senhas não coincidem.',
        'password.min' => 'A senha deve ter pelo menos 6 caracteres.',
        'email.unique' => 'Este e-mail já está cadastrado.'
    ]);

    $id = DB::table('users')->insertGetId([
        'name' => $dados['name'],
        'email' => $dados['email'],
        'password' => Hash::make($dados['password']),
        'created_at' => now(),
        'updated_at' => now()
    ]);

    Auth::loginUsingId($id);
    $request->session()->regenerate();

    return redirect()->route('aluno.inicio');
})->name('cadastro.salvar');

// LOGOUT
Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('login');
})->name('logout');

// PAINEL DO ALUNO (Protegido por 'auth')
Route::middleware('auth')->prefix('aluno')->name('aluno.')->group(function () {

    Route::get('/', function () {
        $totalCursos = DB::table('inscricoes')
            ->where('user_id', Auth::id())
            ->count();

        $totalCertificados = DB::table('certificados')
            ->where('user_id', Auth::id())
            ->count();

        $cursos = DB::table('inscricoes')
            ->join('cursos', 'inscricoes.curso_id', '=', 'cursos.id')
            ->where('inscricoes.user_id', Auth::id())
            ->select('cursos.nome', 'inscricoes.progresso')
            ->limit(3)
            ->get();

        return view('aluno.inicio', compact('totalCursos', 'totalCertificados', 'cursos'));
    })->name('inicio');

    Route::get('/meus-cursos', function () {
        $cursos = DB::table('inscricoes')
            ->join('cursos', 'inscricoes.curso_id', '=', 'cursos.id')
            ->where('inscricoes.user_id', Auth::id())
            ->select(
                'cursos.id',
                'cursos.nome',
                'cursos.descricao',
                'inscricoes.progresso',
                'inscricoes.status'
            )
            ->get();

        return view('aluno.meus-cursos', compact('cursos'));
    })->name('meus-cursos');

    Route::get('/cursos-disponiveis', function () {
        $cursos = DB::table('cursos')
            ->where('ativo', 1)
            ->whereNotIn('id', function ($query) {
                $query->select('curso_id')
                    ->from('inscricoes')
                    ->where('user_id', Auth::id());
            })
            ->get();

        return view('aluno.cursos-disponiveis', compact('cursos'));
    })->name('disponiveis');

    Route::post('/inscrever/{id}', function ($id) {
        $curso = DB::table('cursos')->where('id', $id)->where('ativo', 1)->first();

        if (!$curso) {
            abort(404);
        }

        DB::table('inscricoes')->insertOrIgnore([
            'user_id' => Auth::id(),
            'curso_id' => $id,
            'progresso' => 0,
            'status' => 'Em andamento',
            'created_at' => now(),
            'updated_at' => now()
        ]);

        return redirect()->route('aluno.meus-cursos');
    })->name('inscrever');

    Route::get('/certificados', function () {
        $certificados = DB::table('certificados')
            ->join('cursos', 'certificados.curso_id', '=', 'cursos.id')
            ->where('certificados.user_id', Auth::id())
            ->select('certificados.*', 'cursos.nome')
            ->get();

        return view('aluno.certificados', compact('certificados'));
    })->name('certificados');

    Route::get('/perfil', function () {
        $aluno = Auth::user();
        return view('aluno.perfil', compact('aluno'));
    })->name('perfil');

});