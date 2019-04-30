@if ($errors->any())
    <script defer>
        setTimeout(function () {
            $('#modal-agendamento').openModal();
        }, 1000);
    </script>
@endif
<div id="modal-agendamento" class="modal modal-fixed-footer">
    <div class="modal-content">
        <div class="card-options hide-on-encaixe">
            <ul>
                <li>
                    <a class="modal-close tooltipped" data-position="bottom" data-tooltip="Cancelar">
                        <i class="material-icons">close</i>
                    </a>
                </li>
            </ul>
        </div>
        <span class="modal-title">Marcar horário</span>
        @include('evento.create-form')
    </div>
    <div class="modal-footer">
        <a class="waves-effect waves-light btn"
           onclick="event.preventDefault(); document.getElementById('evento-create').submit();">
            Salvar
        </a>
        <a class="modal-close waves-effect waves-grey btn-flat hide-on-encaixe">
            Cancelar
        </a>
    </div>
</div>