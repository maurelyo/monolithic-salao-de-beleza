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
            let objEvent = $(eventEl).data('event');
            return {
                title: objEvent.no_cliente + ' (' + objEvent.no_servico + ')',
                id: objEvent.id_encaixe,
            }
        }
    });

    var calendarEl = document.getElementById('calendar');
    var url = new URL(window.location.href);
    var date = url.pathname.split('/');
    let datenow = new Date();
    let mesnow =  parseInt(datenow.getMonth()) + 1;
    let defaultDate = date[2] ? date[2] : datenow.getFullYear() + '-' + mesnow + '-' + datenow.getDate();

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
        events: '/eventos',
        locale: 'pt-BR',
        defaultView: 'resourceTimeGridDay',
        selectable: true,
        eventLimit: true, // allow "more" link when too many events
        minTime: '08:00:00',
        maxTime: '21:00:00',
        defaultDate: defaultDate,
        select: function(info) {
            if (info.resource && info.resource.id) {
                $('#no_profissional_agendamento').html('').html(info.resource.title);
                $('#id_profissional').val(info.resource.id);
                $('#hr_inicial').val(info.start.getHours() + ':' + info.start.getMinutes()).material_select();
                $('#hr_final').val(info.end.getHours() + ':' + info.end.getMinutes()).material_select();
                $('#modal-agendamento').openModal();
            }
        },
        eventDrop: function(info) {
            console.log(info);
        },
        eventResize: function(info) {
            console.log(info);
        },
        eventReceive: function(info) {
            $('#no_profissional_agendamento').html('').html(info.event.getResources()[0].title);
            $('#id_profissional').val(info.event.getResources()[0].id);
            $('#hr_inicial').val(info.event.start.getHours() + ':' + info.event.start.getMinutes()).material_select();
            $('#hr_final').val(info.event.start.getHours() + ':' + info.event.start.getMinutes()).material_select();
            // $('#id_cliente_cadastrado').val(info.event.id).material_select();
            $('#modal-agendamento').openModal();
        }
    });
    calendar.render();
});