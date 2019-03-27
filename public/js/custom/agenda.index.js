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
                source: objEvent
            }
        }
    });

    var calendarEl = document.getElementById('calendar');
    var url = new URL(window.location.href);
    var date = url.pathname.split('/');
    let datenow = new Date();
    let mesnow =  parseInt(datenow.getMonth()) + 1;
    let defaultDate = date[2] ? date[2] : datenow.getFullYear() + '-' + mesnow + '-' + datenow.getDate();

    let arrCores = ['#b71c1c','#4a148c','#1a237e','#01579b','#004d40','#33691e','#f57f17','#e65100','#3e2723'];
    profissionais.map((profissional, id) =>{
        profissional.eventBackgroundColor = arrCores[id];
        return profissional;
    });
    var calendar = new Calendar(calendarEl, {
        plugins: [ 'interaction', 'dayGrid', 'timeGrid', 'list', 'resourceDayGrid', 'resourceTimeGrid' ],
        header: {
            left: 'title',
            right: 'resourceTimeGridDay,resourceTimeGridTwoDay,timeGridWeek,dayGridMonth,listWeek'
        },
        editable: true,
        droppable: true,
        drop: function(arg) {
            let objEvent = $(arg.draggedEl).data('event');
            $('#id_encaixe').val(objEvent.id_encaixe);
            $('#id_servico').val(objEvent.id_servico);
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
                let horaInicial = (info.start.getHours() < 10 ? '0' : '') + info.start.getHours();
                let minutoInicial = (info.start.getMinutes() < 10 ? '0' : '') + info.start.getMinutes();
                let horaFinal = (info.end.getHours() < 10 ? '0' : '') + info.end.getHours();
                let minutoFinal = (info.end.getMinutes() < 10 ? '0' : '') + info.end.getMinutes();

                $('#hr_inicial').val(horaInicial + ':' + minutoInicial).material_select();
                $('#hr_final').val(horaFinal + ':' + minutoFinal).material_select();

                $('#no_profissional_agendamento').html('').html(info.resource.title);
                $('#id_profissional').val(info.resource.id);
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
            let horaInicial = (info.event.start.getHours() < 10 ? '0' : '') + info.event.start.getHours();
            let minutoInicial = (info.event.start.getMinutes() < 10 ? '0' : '') + info.event.start.getMinutes();
            let hrFinal = new Date();
            hrFinal.setHours(horaInicial + 1);
            let horaFinal = (hrFinal.getHours() < 10 ? '0' : '') + hrFinal.getHours();
            $('#hr_inicial').val(horaInicial + ':' + minutoInicial).material_select();
            $('#hr_final').val(horaFinal + ':' + minutoInicial).material_select();

            $('#no_profissional_agendamento').html('').html(info.event.getResources()[0].title);
            $('#id_profissional').val(info.event.getResources()[0].id);
            $('.hide-on-encaixe').hide();
            $('#modal-agendamento').openModal();
        }
    });
    calendar.render();
});