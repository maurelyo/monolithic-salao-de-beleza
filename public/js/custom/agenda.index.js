document.addEventListener('DOMContentLoaded', function() {
    var calendarEl = document.getElementById('calendar');

    var calendar = new FullCalendar.Calendar(calendarEl, {
        plugins: [ 'interaction', 'resourceDayGrid', 'resourceTimeGrid' ],
        timeZone: 'UTC',
        locale: 'pt-br',
        defaultView: 'resourceTimeGridDay',
        editable: true,
        selectable: true,
        eventLimit: true, // allow "more" link when too many events
        header: {
            left: 'prev,next today',
            center: 'title',
            right: 'resourceTimeGridDay,resourceTimeGridTwoDay,timeGridWeek,dayGridMonth'
        },
        views: {
            resourceTimeGridTwoDay: {
                type: 'resourceTimeGrid',
                duration: { days: 2 },
                buttonText: '2 days',
            }
        },
        resources: [
            { id: 'a', title: 'Marly' },
            { id: 'b', title: 'Rose', eventColor: 'green' },
            { id: 'c', title: 'Josemara', eventColor: 'orange' },
            { id: 'd', title: 'Beatriz', eventColor: 'red' }
        ],
        events: 'https://fullcalendar.io/demo-events.json?with-resources=4&single-day'
    });

    calendar.render();
});