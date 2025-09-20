HCTObj = new jQuery.noConflict();
    HCTObj(document).ready(function() {
        // image gallery
        HCTObj(document).ready(function() {
         HCTObj('#gallery').cycle();
         HCTObj('marquee#sponsors').marquee('pointer').mouseover(function () {
            HCTObj(this).trigger('stop');
        }).mouseout(function () {
            HCTObj(this).trigger('start');
        }).mousemove(function (event) {
            if (HCTObj(this).data('drag') == true) {
                this.scrollLeft = HCTObj(this).data('scrollX') + (HCTObj(this).data('x') - event.clientX);
            }
        }).mousedown(function (event) {
            HCTObj(this).data('drag', true).data('x', event.clientX).data('scrollX', this.scrollLeft);
        }).mouseup(function () {
            HCTObj(this).data('drag', false);
        });
        });
        
        // news ticker
        var first = 0;
        var speed = 1000;
        var pause = 3500;    
        function removeFirst(){
            first = HCTObj('ul#listticker li:first').html();
            HCTObj('ul#listticker li:first')
            .animate({opacity: 0}, speed)
            .fadeOut('slow', function() { HCTObj(this).remove();} );
            addLast(first);
        }
        
        function addLast(first){
            last = '<li style="display:none">'+first+'</li>';
            HCTObj('ul#listticker').append(last)
            HCTObj('ul#listticker li:last')
            .animate({opacity: 1}, speed)
            .fadeIn('slow')
        } 
        interval = setInterval(removeFirst, pause);
        HCTObj('.blink').blink();
        HCTObj(function () {
            var austDay = new Date();
            austDay = new Date("February 06, 2011 00:00:00");
            HCTObj('#defaultCountdown').countdown({until: austDay, format: 'd',layout: '{dn}'});    
        });