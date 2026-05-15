(function($) {
    $(document).ready(function() {
        // 1. Check of er een h1 staat binnen 'main .entry-content'
        // We gebruiken .length om te kijken of het element bestaat
        if ($('main .entry-content h1').length > 0) {
            
            // 2. Als dat zo is, verwijder dan de h1 in de wp-block-group
            // We gebruiken .remove() om het element volledig uit de DOM te halen
            $('main > .wp-block-group > h1').remove();
            
            // Optioneel: log naar de console voor controle tijdens het testen
            console.log('Dubbele H1 gedetecteerd in content; thema-H1 verwijderd.');
        }
    });
})(jQuery);