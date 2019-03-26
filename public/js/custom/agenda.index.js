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
        timeZone: 'UTC',
        minTime: '08:00:00',
        maxTime: '21:00:00',
        defaultDate: defaultDate,
        select: function(info) {
            if (info.resource && info.resource.id) {
                $('#no_profissional_agendamento').html('').html(info.resource.title);
                $('#id_profissional').val(info.resource.id);
                $('#hr_inicial').val(info.startStr.split('T')[1].substring(0, 5)).material_select();
                $('#hr_final').val(info.endStr.split('T')[1].substring(0, 5)).material_select();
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
            console.log(info.event.title);
        }
    });
    calendar.render();
});