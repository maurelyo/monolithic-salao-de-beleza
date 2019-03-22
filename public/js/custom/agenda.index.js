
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
    var calendar = new Calendar(calendarEl, {
        plugins: [ 'interaction', 'dayGrid', 'timeGrid', 'list', 'resourceDayGrid', 'resourceTimeGrid' ],
        header: {
            left: 'prev,next today',
            center: 'title',
            right: 'resourceTimeGrid,dayGridMonth,timeGridWeek,timeGridDay,listWeek'
        },
        editable: true,
        droppable: true,
        drop: function(arg) {
            arg.draggedEl.parentNode.removeChild(arg.draggedEl);
        },
        // views: {
        //     resourceTimeGridTwoDay: {
        //         type: 'resourceTimeGrid',
        //         duration: { days: 2 },
        //         buttonText: '2 days',
        //     }
        // },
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
        locale: 'pt-br',
        defaultView: 'resourceTimeGridDay',
        selectable: true,
        eventLimit: true, // allow "more" link when too many events
        timeZone: 'UTC',
        minTime: '08:00:00',
        maxTime: '20:00:00',
    });
    calendar.render();
});