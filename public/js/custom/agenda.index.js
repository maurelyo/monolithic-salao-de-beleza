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
        editable: true,
        droppable: true,
        drop: function(arg) {
            let objEvent = $(arg.draggedEl).data('event');
            $('#id_encaixe').val(objEvent.id_encaixe);
            $('#id_servico').val(objEvent.id_servico);
            arg.draggedEl.parentNode.removeChild(arg.draggedEl);
        },
        eventRender: function(info) {
            new Tooltip(info.el, {
                title: info.event.extendedProps.description,
                placement: 'left',
                trigger: 'hover',
                container: 'body'
            });
        },
        resources: profissionais,
        events: [
            {
                "url": "/evento/25720ff0-5b95-11e9-b467-9359da57e489/editar/",
                "resourceId": "25058310-2a54-11e9-a75a-65d659098ee9",
                "title": "Celia Cristina de Oliveira",
                "description": "Celia Cristina de Oliveira (Alongamento - manutenção com Bibiane Nogueira)",
                "start": "2019-05-01 08:00:00",
                "end": "2019-05-01 09:30:00",
                "id": "25720ff0-5b95-11e9-b467-9359da57e489",
                "id_cliente": "a3b1e510-4599-11e9-a96d-d7a674679090",
                "id_servico": "ff620880-2a77-11e9-8fd9-73ecf89a7a0a"
            },
            {
                "url": "/evento/3637f970-5b95-11e9-a69f-9b12a1560742/editar/",
                "resourceId": "25058310-2a54-11e9-a75a-65d659098ee9",
                "title": "Loyane Oliveira de Couto",
                "description": "Loyane Oliveira de Couto (Alongamento - manutenção com Bibiane Nogueira)",
                "start": "2019-05-01 09:30:00",
                "end": "2019-05-01 11:00:00",
                "id": "3637f970-5b95-11e9-a69f-9b12a1560742",
                "id_cliente": "dad9ab70-561f-11e9-8ca2-c1adb0c469aa",
                "id_servico": "ff620880-2a77-11e9-8fd9-73ecf89a7a0a"
            },
            {
                "url": "/evento/6a7293a0-57ac-11e9-a4b8-458b7c2da29e/editar/",
                "resourceId": "25058310-2a54-11e9-a75a-65d659098ee9",
                "title": "Juliana Ivo",
                "description": "Juliana Ivo (Alongamento - manutenção com Bibiane Nogueira)",
                "start": "2019-05-01 11:00:00",
                "end": "2019-05-01 12:30:00",
                "id": "6a7293a0-57ac-11e9-a4b8-458b7c2da29e",
                "id_cliente": "f764dbc0-57ab-11e9-8f31-4b4ece22e6ae",
                "id_servico": "ff620880-2a77-11e9-8fd9-73ecf89a7a0a"
            },
            {
                "url": "/evento/9df992a0-5b98-11e9-b139-6336c4727fbb/editar/",
                "resourceId": "4530f700-2e02-11e9-ae6d-ffeb6c01f7f4",
                "title": "Lorena Bernardes Rodrigues",
                "description": "Lorena Bernardes Rodrigues (Alongamento - manutenção com Marly Francisca)",
                "start": "2019-05-01 08:00:00",
                "end": "2019-05-01 10:00:00",
                "id": "9df992a0-5b98-11e9-b139-6336c4727fbb",
                "id_cliente": "691daaa0-5b98-11e9-8126-7f03abdc4d17",
                "id_servico": "ff620880-2a77-11e9-8fd9-73ecf89a7a0a"
            },
            {
                "url": "/evento/913fb6f0-5b9c-11e9-ab61-a55a15aff715/editar/",
                "resourceId": "4530f700-2e02-11e9-ae6d-ffeb6c01f7f4",
                "title": "Gislaine da Silva",
                "description": "Gislaine da Silva (Alongamento - manutenção com Marly Francisca)",
                "start": "2019-05-01 11:00:00",
                "end": "2019-05-01 13:00:00",
                "id": "913fb6f0-5b9c-11e9-ab61-a55a15aff715",
                "id_cliente": "599c3af0-5b9c-11e9-ad39-235b22621b65",
                "id_servico": "ff620880-2a77-11e9-8fd9-73ecf89a7a0a"
            },
            {
                "url": "/evento/bc52c2e0-6afa-11e9-8851-73519d325dc8/editar/",
                "resourceId": "a4d76c60-2e00-11e9-a437-adf87a2e0b47",
                "title": "Adriana Cordeiro de Macedo",
                "description": "Adriana Cordeiro de Macedo (Alongamento - manutenção com Bruna Rodrigues)",
                "start": "2019-05-01 16:00:00",
                "end": "2019-05-01 16:30:00",
                "id": "bc52c2e0-6afa-11e9-8851-73519d325dc8",
                "id_cliente": "327fe6a0-5bb0-11e9-a30f-259873f274fb",
                "id_servico": "ff620880-2a77-11e9-8fd9-73ecf89a7a0a"
            }
        ],
        // events: {
        //     url: '/eventos',
        //     extraParams: function() {
        //         if (profissionalSelecionado) {
        //             return {
        //                 idProfissional: getProfissionalSelecionado()
        //             };
        //         }
        //     }
        // },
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
            if (info.resource && info.resource.id) {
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
