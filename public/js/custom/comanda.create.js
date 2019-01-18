$(document).ready(function(){
    $('input.autocomplete').autocomplete({
        data: {
            "Apple": null,
            "Microsoft": null,
            "Google": 'https://placehold.it/250x250',
            "Google1": 'https://placehold.it/250x250',
            "Google2": 'https://placehold.it/250x250',
            "Google3": 'https://placehold.it/250x250',
            "Google4": 'https://placehold.it/250x250',
            "Google5": 'https://placehold.it/250x250',
            "Google6": 'https://placehold.it/250x250',
            "Google7": 'https://placehold.it/250x250',
            "Google8": 'https://placehold.it/250x250',
            "Google9": 'https://placehold.it/250x250',
            "Google0": 'https://placehold.it/250x250',
        },
        autoFormCreation: false
    });

    var stepper = document.querySelector('.stepper');
    new MStepper(stepper, {
        // options
        firstActive: 0 // this is the default
    })
});