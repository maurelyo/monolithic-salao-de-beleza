$(document).ready(function() {
    let profissionalSelecionado = null;

    let calendarEl = document.getElementById('calendar');
    let calendar = new FullCalendar.Calendar(calendarEl, {
        plugins: [ 'interaction', 'dayGrid', 'timeGrid', 'list', 'resourceDayGrid', 'resourceTimeGrid' ],
        header: {
            center: 'resourceTimeGridDay,timeGridWeek,dayGridMonth,listWeek',
        },
        resources: profissionais,
        events: {
            url: '/eventos',
            extraParams: function() {
                if (profissionalSelecionado) {
                    return {
                        idProfissional: getProfissionalSelecionado()
                    };
                }
            }
        },
    });

    $('select#id_profissional_agenda').select2({placeholder: 'Escolha o profissional'}).change(function(elem) {
        profissionalSelecionado = elem.target.value;

        calendar.refetchResources();
        let objProfissional = calendar.getResourceById(profissionalSelecionado);
        calendar.getResources().map(profissional => profissional.remove());
        calendar.addResource(objProfissional);
        calendar.refetchEvents();
    });
    calendar.render();
});
