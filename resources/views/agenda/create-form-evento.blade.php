<form id="evento-create" class="col s12" method="POST"
      action="{{ isset($evento) ? route('evento.update', $evento) : route('evento.store') }}">
    @csrf
    @if(isset($evento))
        @method('PUT')
    @endif
    @include('agenda.create-form-cliente')
    <div class="row">
        <div class="col s12">
            <div class="divider"></div>
        </div>
    </div>
    <div class="row">
        <div class="input-field col s12 m7">
            <select class="js-states browser-default" tabindex="-1"
                    id="id_servico" name="id_servico" style="width: 100% !important" required>
                <option value="">Selecione</option>
                @foreach($servicos as $servicoSelect)
                    <option value="{{ $servicoSelect->id_servico }}">{{ $servicoSelect->no_servico }}</option>
                @endforeach
            </select>
            @if ($errors->has('id_servico'))
                <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $errors->first('id_servico') }}</strong>
                                                    </span>
            @endif
        </div>
        <div class="input-field col s12 m5">
            <label for="dt_encaixe">Data (opcional)</label>
            <input id="dt_encaixe" name="dt_encaixe" type="text" class="datepicker"
                   value="{{ isset($encaixe->dt_encaixe) ? $encaixe->dt_encaixe->format('d/m/Y') : old('dt_encaixe') }}">
            @if ($errors->has('dt_encaixe'))
                <span class="invalid-feedback" role="alert">
                                                <strong>{{ $errors->first('dt_encaixe') }}</strong>
                                            </span>
            @endif
        </div>
    </div>
</form>