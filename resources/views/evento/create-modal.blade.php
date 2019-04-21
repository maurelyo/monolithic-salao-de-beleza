@if ($errors->any())
    <script defer>
        setTimeout(function () {
            $('#modal-agendamento').openModal();
        }, 1000);
    </script>
@endif
<div id="modal-agendamento" class="modal">
    <div class="modal-content">
        <div class="row">
            <div class="col s12">
                <span class="modal-title">Marcar horário</span>
            </div>
        </div>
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