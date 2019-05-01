$(document).ready(function() {
    let profissionalSelecionado = null;

    /* initialize the external events
    -----------------------------------------------------------------*/

    let containerEl = document.getElementById('external-encaixes');
    if (containerEl) {
        new FullCalendarInteraction.Draggable(containerEl, {
            itemSelector: '.item-encaixe',
            eventData: function(eventEl) {
                let objEvent = $(eventEl).data('event');
                return {
                    title: objEvent.no_cliente + ' (' + objEvent.no_servico + ')',
                    id: objEvent.id_encaixe,
                    source: objEvent
                }
            }
        });
    }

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

    setTimeout(function () {
        calendar.render();
    }, 1500);

    function getProfissionalSelecionado()
    {
        return profissionalSelecionado;
    }

    function alterarEvento (info)
    {
        let dateStart = info.event.start;
        let dateEnd = info.event.end;

        let mesTratado = getMesTratado(dateStart);
        let diaTratado = getDiaTratado(dateStart);
        // let dtAgenda = dateStart.getFullYear() + '-' + mesTratado + '-' + diaTratado;

        let horaInicial = (dateStart.getHours() < 10 ? '0' : '') + dateStart.getHours();
        let minutoInicial = (dateStart.getMinutes() < 10 ? '0' : '') + dateStart.getMinutes();

        let horaFinal = (dateEnd.getHours() < 10 ? '0' : '') + dateEnd.getHours();
        let minutoFinal = (dateEnd.getMinutes() < 10 ? '0' : '') + dateEnd.getMinutes();

        if (info.newResource) {
            $('#evento-drop-form #id_profissional').val(info.newResource.id);
        }
        $('#evento-drop-form #dt_agenda').val(diaTratado + '/' + mesTratado + '/' + dateStart.getFullYear());
        $('#evento-drop-form #hr_inicial').val(horaInicial + ':' + minutoInicial);
        $('#evento-drop-form #hr_final').val(horaFinal + ':' + minutoFinal);
        $('#evento-drop-form').attr('action', 'http://' + window.location.host + '/evento/' + info.event.id).submit();
    }

    function getDiaTratado(dateStart)
    {
        return (dateStart.getDate() < 10 ? '0' : '') + dateStart.getDate();
    }

    function getMesTratado(dateStart)
    {
        let mesSelecionado =  parseInt(dateStart.getMonth()) + 1;
        return (mesSelecionado < 10 ? '0' : '') + mesSelecionado
    }

    $('select#id_cliente_cadastrado').select2({placeholder: 'Escolha o cliente'});
    $('select#id_servico').select2({placeholder: 'Escolha o serviço'});
    $('select#id_profissional_agenda').select2({placeholder: 'Escolha o profissional'}).change(function(elem) {
        profissionalSelecionado = elem.target.value;

        calendar.refetchResources();
        let objProfissional = calendar.getResourceById(profissionalSelecionado);
        calendar.getResources().map(profissional => profissional.remove());
        calendar.addResource(objProfissional);
        calendar.refetchEvents();
    });
});
