import './bootstrap';

document.addEventListener('DOMContentLoaded', function () {
    
    let isSpinning = false;
    let selectedItem = null;
    
    function spin(){
        if (isSpinning) return;
        isSpinning = true;
         $('#suggestion').addClass('hidden'); 
         $('#btn-random').addClass('hidden');
        const randomIndex = Math.floor(Math.random() * $('.ms-slider .ms-item').length); 
        const item = $('.ms-slider .ms-item').eq(randomIndex).data('name');
        selectedItem = item;
        const anglePerItem = 360 / $('.ms-slider .ms-item').length;
        const extraSpins = 10 * 360;
        const currentRotation =  extraSpins + randomIndex * anglePerItem;
        $('.ms-slider').css('transition', 'none');
        $('.ms-slider').css('transform', `perspective(1000px) rotateX(0deg)`);

        $('.ms-slider').offset();

        $('.ms-slider').css('transition', 'transform 5s cubic-bezier(.4, 0, .2, 1)');
        $('.ms-slider').css('transform', `perspective(1000px) rotateX(-${currentRotation}deg)`);
    }
    $('#btn-random').on('click', spin);
    $('#btn-random-again').on('click', spin);
    
    $('.ms-slider').on('transitionend', function() {
        if (!selectedItem) return;
        $('#suggestion-name').text(selectedItem);
        $('#suggestion').removeClass('hidden'); 
        isSpinning = false;
    });


});
