<?php

use Livewire\Component;

new class extends Component
{
    public string $mode = 'login';

    public function setMode(string $mode): void
    {
        $this->mode = in_array($mode, ['login', 'register'], true) ? $mode : 'login';
    }

    public function submit(): void
    {
        $this->redirect('/admin');
    }
};
?>

<div class="auth-card">
    <div class="auth-header">
        <span class="mini-badge">Acesso rápido</span>
        <h2>{{ $mode === 'login' ? 'Entrar' : 'Criar conta' }}</h2>
    </div>

    <div class="auth-tabs" role="tablist" aria-label="Tipo de acesso">
        <button type="button" class="tab-button {{ $mode === 'login' ? 'active' : '' }}" wire:click="setMode('login')">
            Login
        </button>
        <button type="button" class="tab-button {{ $mode === 'register' ? 'active' : '' }}" wire:click="setMode('register')">
            Cadastro
        </button>
    </div>

    <form wire:submit.prevent="submit" class="auth-form">
        @csrf

        @if ($mode === 'register')
            <label>
                Nome completo
                <input type="text" name="name" placeholder="Seu nome" />
            </label>
        @endif

        <label>
            E-mail
            <input type="email" name="email" placeholder="seu@email.com" />
        </label>

        @if ($mode === 'register')
            <label>
                Telefone
                <input type="tel" name="phone" placeholder="(11) 99999-0000" />
            </label>
        @endif

        <label>
            Senha
            <input type="password" name="password" placeholder="Sua senha" />
        </label>

        <button type="submit" class="form-button">
            {{ $mode === 'login' ? 'Entrar no painel' : 'Criar conta' }}
        </button>
    </form>
</div>