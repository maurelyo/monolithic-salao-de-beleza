@csrf
<div class="input-field col s12 m7">
    <div class="row">
        <div class="input-field col s12">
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
        <div class="input-field col s12">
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
    </div>
</div>
<div class="input-field col s12 m5">
    <div class="row">
        <div class="input-field col s12">
            <i class="material-icons prefix">cake</i>
            <input id="dt_nascimento" name="dt_nascimento" type="text"
                   class="validate form-control{{ $errors->has('dt_nascimento') ? ' is-invalid' : '' }}"
                   value="{{ isset($cliente->dt_nascimento) ? $cliente->getDtNascimento() : old('dt_nascimento') }}">
            <label for="dt_nascimento">Data de nascimento</label>
            @if ($errors->has('dt_nascimento'))
                <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $errors->first('dt_nascimento') }}</strong>
                                                    </span>
            @endif
        </div>
        <div class="input-field col s12">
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
</div>