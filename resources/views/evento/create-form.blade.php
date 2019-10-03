<form id="evento-create" class="col s12" method="POST"
      action="{{ isset($evento) ? route('evento.update', $evento) : route('evento.store') }}">
    @csrf
    @if(isset($evento))
        @method('PUT')
    @endif
{{--    <input type="hidden" id="dt_agenda" name="dt_agenda" value="{{ $dt_agenda }}">--}}
    <input type="hidden" id="id_encaixe" name="id_encaixe" value="{{ old('id_encaixe') }}">
    <div class="hide-on-encaixe">
        @include('agenda.create-form-cliente')
    </div>
    <div class="row hide-on-encaixe">
        <div class="col s12">
            <div class="divider"></div>
        </div>
    </div>
    <div class="row">
        <div class="col s12 m2">
            <p style="margin-bottom: 23px;">
                <span class="light-blue-text">Dia</span><br>
                <input id="dt_agenda" name="dt_agenda" type="text" class="datepicker"
                       required
                       value="{{ isset($dt_agenda) ? $dt_agenda->format('d/m/Y') : old('dt_agenda') }}">
                @if ($errors->has('dt_agenda'))
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $errors->first('dt_agenda') }}</strong>
                    </span>
                @endif
{{--                <b id="dt_agenda_label">{{ DateTime::createFromFormat('Y-m-d', $dt_agenda)->format('d/m/Y') }}</b>--}}
            </p>
        </div>
        <div class="col s5 m2">
            <p>
                <span class="light-blue-text">Começa</span>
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
            </p>
        </div>
        <div class="col s5 offset-s2 m2">
            <p>
                <span class="light-blue-text">Termina</span>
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
            </p>
        </div>
        <div class="col s12 m6">
            <p>
                <span class="light-blue-text">Profissional</span>
                <select class="js-states browser-default" tabindex="-1"
                        id="id_profissional" name="id_profissional" style="width: 100% !important">
                    <option value="">Selecione</option>
                    @forelse($profissionals as $profissionalSelect)
                        @if(((isset($evento->id_profissional) && $evento->id_profissional === $profissionalSelect->id_profissional)) ||
                            old('id_profissional') == $profissionalSelect->id_profissional)
                            <option selected="selected" value="{{ $profissionalSelect->id_profissional }}">{{ $profissionalSelect->no_profissional }}</option>
                        @else
                            <option value="{{ $profissionalSelect->id_profissional }}">{{ $profissionalSelect->no_profissional }}</option>
                        @endif
                    @empty
                        <option value="">Nenhum profissional cadastrado</option>
                    @endforelse
                </select>
                @if ($errors->has('id_profissional'))
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $errors->first('id_profissional') }}</strong>
                    </span>
                @endif
            </p>
        </div>
    </div>
    <div class="row hide-on-encaixe">
        <div class="col s12">
            <p>
                <span class="light-blue-text">Serviço</span>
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
            </p>
        </div>
    </div>
    @if(isset($evento))
        <div class="row">
            <div class="input-field col s12">
                <div class="switch m-b-md">
                    <label>
                        <input id="in_confirmado" name="in_confirmado"
                               type="checkbox"
                                {{ isset($evento->in_confirmado) ? $evento->in_confirmado ? 'checked' : '' : '' }}
                        >
                        <span class="lever"></span>
                        Presença confirmada
                    </label>
                </div>
            </div>
        </div>
    @endif
</form>
<script src="{{ asset('plugins/select2/js/select2.min.js') }}" defer></script>
<script src="{{ asset('js/custom/evento.create.js') }}" defer></script>