@extends('layouts.base')

@section('titulo', 'Registrar')

@section('conteudo')

    @if ($errors->any())
        <div>
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif 

    <form action="{{ route('login.post') }}" method="POST">
        @csrf
        <div class="form">

            <div class="mb-3">                
                <label for="inputEmail" class="form-label">Email</label>
                <input name="email" class="form-control" id="inputEmail" type="email" value="{{ old('email') }}" placeholder="Digite aqui o seu Email" required>
            </div>

            <div class="mb-3">                
                <label for="inputSenha" class="form-label">Senha</label>
                <input name="password" class="form-control" id="inputSenha" type="password" placeholder="Digite aqui sua senha" required>

            </div>
            <div class="mc-3">
                <button type="submit" class="btn">Entrar</button>
                <a class="link" href="{{ 'register' }}">Registrar</a>
            </div>
        </div>
    </form>

@endsection