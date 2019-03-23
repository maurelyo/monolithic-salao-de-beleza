document.addEventListener('DOMContentLoaded', function() {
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
        resources: [
            { id: 'a', title: 'Marly' },
            { id: 'b', title: 'Rose', eventColor: 'green' },
            { id: 'c', title: 'Josemara', eventColor: 'orange' },
            { id: 'd', title: 'Beatriz', eventColor: 'red' },
            { id: 'e', title: 'Beatriz', eventColor: 'red' },
            { id: 'f', title: 'Beatriz', eventColor: 'red' },
            { id: 'g', title: 'Beatriz', eventColor: 'red' },
            { id: 'h', title: 'Beatriz', eventColor: 'red' },
            { id: 'i', title: 'Beatriz', eventColor: 'red' }
        ],
        events: 'https://fullcalendar.io/demo-events.json?with-resources=4&single-day',
        locale: 'pt-BR',
        defaultView: 'resourceTimeGridDay',
        selectable: true,
        eventLimit: true, // allow "more" link when too many events
        timeZone: 'UTC',
        minTime: '08:00:00',
        maxTime: '20:00:00',
        defaultDate: date[2] ? date[2] : new Date()
    });
    calendar.render();
});