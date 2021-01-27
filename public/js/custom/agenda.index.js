$(document).ready(function() {
    let profissionalSelecionado = null;

    /* initialize the external events
    -----------------------------------------------------------------*/

    let containerEl = $('#external-encaixes')[0];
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

    let calendarEl = $('#calendar')[0];
    let url = new URL(window.location.href);
    let date = url.pathname.split('/');
    let defaultDate = date[2] ? date[2] : null;

    let calendar = new FullCalendar.Calendar(calendarEl, {
        businessHours: [
            {
                daysOfWeek: [2, 3, 4, 5, 6],
                startTime: '08:00',
                endTime: '12:00'
            },
            {
                daysOfWeek: [2, 3, 4, 5, 6],
                startTime: '13:00',
                endTime: '21:00'
            }
        ],
        nowIndicator: true,
        views: {
            resourceTimeGridDay: {
                allDaySlot: false,
                slotLabelFormat: [
                    {
                        // omitZeroMinute: true,
                        hour: 'numeric',
                        minute: '2-digit',
                        meridiem: 'short'
                    }
                ],
            },
            timeGridWeek: {
                allDaySlot: false,
                slotLabelFormat: [
                    {
                        // omitZeroMinute: true,
                        hour: 'numeric',
                        minute: '2-digit',
                        meridiem: 'short'
                    }
                ]
                // timeGridEventMinHeight: 150,
            }
        },
        plugins: [ 'interaction', 'dayGrid', 'timeGrid', 'list', 'resourceDayGrid', 'resourceTimeGrid' ],
        header: {
            left: 'title',
            center: 'resourceTimeGridDay,timeGridWeek,dayGridMonth,listWeek',
            right: 'prev,next'
        },
        navLinks: true,
        editable: !isUsuarioComum,
        droppable: true,
        drop: function(arg) {
            let objEvent = $(arg.draggedEl).data('event');
            $('#id_encaixe').val(objEvent.id_encaixe);
            $('#id_servico').val(objEvent.id_servico);
            arg.draggedEl.parentNode.removeChild(arg.draggedEl);
        },
        eventRender: function(info) {
            let textConfirmacao = '';
            if (info.event.extendedProps.in_confirmado === true) {
                textConfirmacao = 'Presença confirmada: ';
            }
            if (info.event.extendedProps.in_confirmado === false) {
                textConfirmacao = 'Cancelado: ';
            }
            new Tooltip(info.el, {
                title: textConfirmacao + info.event.extendedProps.description,
                placement: 'left',
                trigger: 'hover',
                container: 'body'
            });
        },
        resources: profissionais,
        events: {
            url: '/eventos',
            success: function(content) {
                content.forEach((evento) => {
                   if (evento.in_confirmado === true) {
                       evento.backgroundColor = '#1B5E20';
                   }
                   if (evento.in_confirmado === false) {
                       evento.backgroundColor = '#ad1457';
                   }
                });
                return content;
            },
            extraParams: function() {
                if (profissionalSelecionado) {
                    return {
                        idProfissional: getProfissionalSelecionado()
                    };
                }
            }
        },
        locale: 'pt-BR',
        defaultView: 'resourceTimeGridDay',
        selectable: true,
        eventLimit: true, // allow "more" link when too many events
        minTime: '08:00:00',
        maxTime: '21:00:00',
        defaultDate: defaultDate,
        height: 'auto',
        contentHeight: 'auto',
        // loading: false,
        // aspectRatio: 4,
        select: function(info) {
            if (info.resource && info.resource.id && !isUsuarioComum) {
                let dateStart = info.start;
                let horaInicial = (dateStart.getHours() < 10 ? '0' : '') + dateStart.getHours();
                let minutoInicial = (dateStart.getMinutes() < 10 ? '0' : '') + dateStart.getMinutes();
                let horaFinal = (info.end.getHours() < 10 ? '0' : '') + info.end.getHours();
                let minutoFinal = (info.end.getMinutes() < 10 ? '0' : '') + info.end.getMinutes();

                let diaTratado = getDiaTratado(dateStart);
                let mesTratado = getMesTratado(dateStart);

                $('#dt_agenda').val(diaTratado + '/' + mesTratado + '/' + dateStart.getFullYear());
                $('#dt_agenda_label').html(diaTratado + '/' + mesTratado + '/' + dateStart.getFullYear());

                $('#hr_inicial').val(horaInicial + ':' + minutoInicial).material_select();
                $('#hr_final').val(horaFinal + ':' + minutoFinal).material_select();

                $('#id_profissional').select2('val', info.resource.id);
                $('#modal-agendamento').openModal();
            }
        },
        eventDrop: function(info) {
            alterarEvento(info);
        },
        eventResize: function(info) {
            alterarEvento(info);
        },
        eventReceive: function(info) {
            console.log(info);
            let dateStart = info.event.start;
            let horaInicial = (dateStart.getHours() < 10 ? '0' : '') + dateStart.getHours();
            let minutoInicial = (dateStart.getMinutes() < 10 ? '0' : '') + dateStart.getMinutes();
            let diaTratado = getDiaTratado(dateStart);
            let mesTratado = getMesTratado(dateStart);

            $('#dt_agenda').val(diaTratado + '/' + mesTratado + '/' + dateStart.getFullYear());
            $('#dt_agenda_label').html(diaTratado + '/' + mesTratado + '/' + dateStart.getFullYear());
            $('#hr_inicial').val(horaInicial + ':' + minutoInicial).material_select();

            let dateFinal = new Date();
            dateFinal.setHours(++horaInicial);
            let horaFinal = (dateFinal.getHours() < 10 ? '0' : '') + dateFinal.getHours();
            $('#hr_final').val(horaFinal + ':' + minutoInicial).material_select();

            $('#id_profissional').select2('val', info.event.getResources()[0].id);
            $('.hide-on-encaixe').hide();
            $('#modal-agendamento').openModal();
        }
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
        $('#evento-drop-form').attr('action', 'https://' + window.location.host + '/evento/' + info.event.id).submit();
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
