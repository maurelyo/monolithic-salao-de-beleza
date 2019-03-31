<form id="evento-create" class="col s12" method="POST"
      action="{{ isset($evento) ? route('evento.update', $evento) : route('evento.store') }}">
    @csrf
    @if(isset($evento))
        @method('PUT')
    @endif
    <input type="hidden" id="id_profissional" name="id_profissional" value="{{ isset($evento) ? $evento->id_profissional : old('id_profissional') }}">
    <input type="hidden" id="dt_agenda" name="dt_agenda" value="{{ $dt_agenda }}">
    <input type="hidden" id="id_encaixe" name="id_encaixe" value="{{ old('id_encaixe') }}">
    <div class="row">
        <div class="col s12 m6">
            <span class="light-blue-text">Hora</span><br>
            <div class="m-t-n-md">
                <div class="input-field col s1 center-align">
                    <i class="material-icons prefix m-t-xs m-l-n-md">access_time</i>
                </div>
                <div class="input-field col s5">
                    <select id="hr_inicial" name="hr_inicial">
                        @foreach($intervaloagenda as $hora)
                            @if((isset($hr_inicial) && $hr_inicial == $hora) || old('hr_inicial') == $hora)
                                <option selected="selected" value="{{ $hora }}">{{ $hora }}</option>
                            @else
                                <option value="{{ $hora }}">{{ $hora }}</option>
                            @endif
                        @endforeach
                    </select>
                    @if ($errors->has('hr_inicial'))
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $errors->first('hr_inicial') }}</strong>
                        </span>
                    @endif
                </div>
                <div class="input-field col s1">
                    <p class="m-t-lg" style="margin-left: -10px;">até</p>
                </div>
                <div class="input-field col s5">
                    <select id="hr_final" name="hr_final">
                        @foreach($intervaloagenda as $hora)
                            @if((isset($hr_final) && $hr_final == $hora) || old('hr_final') == $hora)
                                <option selected="selected" value="{{ $hora }}">{{ $hora }}</option>
                            @else
                                <option value="{{ $hora }}">{{ $hora }}</option>
                            @endif
                        @endforeach
                    </select>
                    @if ($errors->has('hr_final'))
                        <span class="invalid-feedback" role="alert">
                    <strong>{{ $errors->first('hr_final') }}</strong>
                </span>
                    @endif
                </div>
            </div>
        </div>
        <div class="col s6 m2">
            <p>
                <span class="light-blue-text">Dia</span><br>
                <b>{{ DateTime::createFromFormat('Y-m-d', $dt_agenda)->format('d/m/Y') }}</b><br>
            </p>
        </div>
        <div class="col s16 m4">
            <p>
                <span class="light-blue-text">Profissional</span><br>
                <b id="no_profissional_agendamento">{{ isset($evento) ? $evento->profissional->user->name : '-' }}</b><br>
            </p>
        </div>
    </div>
    <div class="row hide-on-encaixe">
        <div class="col s12">
            <select class="js-states browser-default" tabindex="-1"
                    id="id_servico" name="id_servico" style="width: 100% !important" required>
                <option value="">Selecione</option>
                @foreach($servicos as $servicoSelect)
                    @if((isset($servico) && isset($servico->id_servico) && $servico->id_servico == $servicoSelect->id_servico) ||
                        old('id_servico') == $servicoSelect->id_servico)
                        <option selected="selected" value="{{ $servicoSelect->id_servico }}">{{ $servicoSelect->no_servico }}</option>
                    @else
                        <option value="{{ $servicoSelect->id_servico }}">{{ $servicoSelect->no_servico }}</option>
                    @endif
                @endforeach
            </select>
            @if ($errors->has('id_servico'))
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $errors->first('id_servico') }}</strong>
                </span>
            @endif
        </div>
    </div>
    <div class="row hide-on-encaixe">
        <div class="col s12">
            <div class="divider"></div>
        </div>
    </div>
    <div class="hide-on-encaixe">
        @include('agenda.create-form-cliente')
    </div>
</form>
<script src="{{ asset('plugins/select2/js/select2.min.js') }}" defer></script>
<script src="{{ asset('js/custom/evento.create.js') }}" defer></script>