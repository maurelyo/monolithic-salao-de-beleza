@csrf
<div class="row">
    <div class="input-field col s12 m5 l7">
        <i class="material-icons prefix">assignment_ind</i>
        <input id="no_cliente" name="no_cliente" type="text"
               maxlength="200"
               class="validate form-control{{ $errors->has('no_cliente') ? ' is-invalid' : '' }}"
               data-length="200" autofocus value="{{ isset($cliente->no_cliente) ? $cliente->no_cliente : old('no_cliente') }}">
        <label for="no_cliente">Nome completo</label>
        @if ($errors->has('no_cliente'))
            <span class="invalid-feedback" role="alert">
                <strong>{{ $errors->first('no_cliente') }}</strong>
            </span>
        @endif
    </div>
    <div class="input-field col s12 m5 l5">
        <i class="material-icons prefix">phone</i>
        <input id="nu_telefone" name="nu_telefone" type="tel"
               class="validate form-control{{ $errors->has('dt_nascimento') ? ' is-invalid' : '' }}"
               value="{{ isset($cliente->nu_telefone) ? $cliente->nu_telefone : old('nu_telefone') }}">
        <label for="nu_telefone">Celular</label>
        @if ($errors->has('nu_telefone'))
            <span class="invalid-feedback" role="alert">
            <strong>{{ $errors->first('nu_telefone') }}</strong>
        </span>
        @endif
    </div>
</div>
<div class="row">
    <div class="input-field col s12 m5 l7">
        <i class="material-icons prefix">alternate_email</i>
        <input id="no_email" name="no_email" type="email"
               maxlength="150" value="{{ isset($cliente->no_email) ? $cliente->no_email : old('no_email') }}"
               class="validate form-control{{ $errors->has('no_email') ? ' is-invalid' : '' }}">
        <label for="no_email">E-mail (opcional)</label>
        @if ($errors->has('no_email'))
            <span class="invalid-feedback" role="alert">
                <strong>{{ $errors->first('no_email') }}</strong>
            </span>
        @endif
    </div>
    <div class="input-field col s12 m5 l5">
        <i class="material-icons prefix">cake</i>
        <input id="dt_nascimento" name="dt_nascimento" type="text"
               class="validate form-control{{ $errors->has('dt_nascimento') ? ' is-invalid' : '' }}"
               value="{{ isset($cliente->dt_nascimento) ? $cliente->getDtNascimento() : old('dt_nascimento') }}">
        <label for="dt_nascimento">Aniversário (opcional)</label>
        @if ($errors->has('dt_nascimento'))
            <span class="invalid-feedback" role="alert">
                <strong>{{ $errors->first('dt_nascimento') }}</strong>
            </span>
        @endif
    </div>
</div>
<div class="row">
    <div class="input-field col s12">
        <div class="switch m-b-md">
            <label>
                <input id="in_aceita_sms" name="in_aceita_sms"
                       type="checkbox"
                        {{ isset($cliente->in_aceita_sms) ? $cliente->in_aceita_sms ? 'checked' : '' : 'checked' }}>
                <span class="lever"></span>
                Aceita receber notificações pelo celular
            </label>
        </div>
    </div>
</div>
<script src="{{ asset('plugins/jquery-validation/jquery.validate.min.js') }}" defer></script>
<script src="{{ asset('js/custom/cliente.create.js') }}" defer></script>