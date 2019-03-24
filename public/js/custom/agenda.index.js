document.addEventListener('DOMContentLoaded', function() {

    $('select#id_cliente_cadastrado').select2({placeholder: 'Pesquisar cliente'});
    $('select#id_servico').select2({placeholder: 'Selecione o serviço'});

    var Calendar = FullCalendar.Calendar;
    var Draggable = FullCalendarInteraction.Draggable;

    /* initialize the external events
    -----------------------------------------------------------------*/

    var containerEl = document.getElementById('external-encaixes');
    new Draggable(containerEl, {
        itemSelector: '.item-encaixe',
        eventData: function(eventEl) {
            return {
                title: eventEl.innerText.trim()
            }
        }
    });

    var calendarEl = document.getElementById('calendar');
    var url = new URL(window.location.href);
    var date = url.pathname.split('/');
    let datenow = new Date();
    let mesnow =  parseInt(datenow.getMonth()) + 1;

    var calendar = new Calendar(calendarEl, {
        plugins: [ 'interaction', 'dayGrid', 'timeGrid', 'list', 'resourceDayGrid', 'resourceTimeGrid' ],
        header: {
            left: 'title',
            right: 'resourceTimeGridDay,resourceTimeGridTwoDay,timeGridWeek,dayGridMonth,listWeek'
        },
        editable: true,
        droppable: true,
        drop: function(arg) {
            arg.draggedEl.parentNode.removeChild(arg.draggedEl);
        },
        resources: profissionais,
        // events: 'https://fullcalendar.io/demo-events.json?with-resources=4&single-day',
        events: [{"resourceId":"6a8f2748-86de-4ed4-a2cd-a0976e493680","title":"Sueli (Alongamento - manutenção)","start":"2019-03-23T12:00:00+00:00","end":"2019-03-23T13:30:00+00:00"},{"resourceId":"b","title":"event 3","start":"2019-03-23T12:00:00+00:00","end":"2019-03-24T06:00:00+00:00"},{"resourceId":"c","title":"event 4","start":"2019-03-23T07:30:00+00:00","end":"2019-03-23T09:30:00+00:00"},{"resourceId":"d","title":"event 5","start":"2019-03-23T10:00:00+00:00","end":"2019-03-23T15:00:00+00:00"},{"resourceId":"a","title":"event 2","start":"2019-03-23T09:00:00+00:00","end":"2019-03-23T14:00:00+00:00"}],
        locale: 'pt-BR',
        defaultView: 'resourceTimeGridDay',
        selectable: true,
        eventLimit: true, // allow "more" link when too many events
        timeZone: 'UTC',
        minTime: '08:00:00',
        maxTime: '21:00:00',
        defaultDate: date[2] ? date[2] : datenow.getFullYear() + '-' + mesnow + '-' + datenow.getDate(),
        select: function(info) {
            $('#modal-agendamento').openModal();
            // title: "Agendar com " + info.resource.title + "?",
            //     text: "De " + info.startStr + " até as " + info.endStr,
        }
    });
    calendar.render();
});