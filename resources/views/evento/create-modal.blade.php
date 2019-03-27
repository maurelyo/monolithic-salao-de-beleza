<div id="modal-agendamento" class="modal">
    <div class="modal-content">
        <h4>Marcar horário</h4>
        @include('evento.create-form')
    </div>
    <div class="modal-footer">
        <a class="waves-effect waves-light btn"
           onclick="event.preventDefault(); document.getElementById('evento-create').submit();">
            Salvar
        </a>
        <a class="modal-close waves-effect waves-grey btn-flat">
            Cancelar
        </a>
        {{--<a href="#!" class="modal-close waves-effect waves-green btn-flat">Agree</a>--}}
    </div>
</div>