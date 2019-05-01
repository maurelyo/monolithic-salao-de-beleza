$(document).ready(function() {
    let profissionalSelecionado = null;

    let calendarEl = document.getElementById('calendar');
    let url = new URL(window.location.href);
    let date = url.pathname.split('/');
    let datenow = new Date();
    let mesnow =  parseInt(datenow.getMonth()) + 1;
    let defaultDate = date[2] ? date[2] : datenow.getFullYear() + '-' + mesnow + '-' + datenow.getDate();

    let arrCores = ['#b71c1c','#4a148c','#1a237e','#01579b','#004d40','#33691e','#f57f17','#e65100','#3e2723'];
    profissionais.map((profissional, id) =>{
        profissional.eventBackgroundColor = arrCores[id];
        return profissional;
    });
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
        defaultDate: defaultDate,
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
