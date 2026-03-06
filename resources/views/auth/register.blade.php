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

    <form action="{{ route('register.store') }}" method="POST">
        @csrf
        <div class="form">
            <div class="mb-3">                
                <label for="inputName" class="form-label">Nome</label>
                <input name="name" class="form-control" id="inputName" type="text" value="{{ old('name') }}" placeholder="Digite aqui o seu nome completo" required>
            </div>

            <div class="mb-3">                
                <label for="inputEmail" class="form-label">Email</label>
                <input name="email" class="form-control" id="inputEmail" type="email" value="{{ old('email') }}" placeholder="Digite aqui o seu Email" required>
            </div>

            <div class="mb-3">                
                <label for="inputSenha" class="form-label">Senha</label>
                <input name="password" class="form-control" id="inputSenha" type="password" placeholder="Digite aqui sua senha" required>

            </div>

            <div class="mb-3">                
                <label for="password-confirmation" class="form-label">Confirmar Senha</label>
                <input name="password_confirmation" class="form-control" id="password-confirmation" type="password" placeholder="Confirme sua senha" required>
            </div>
            <div class="mb-3">                
                <button type="submit" class="btn">Cadastrar-se</button>
            </div>
        </div>
    </form>
@endsection 