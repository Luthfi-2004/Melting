// File: public/assets/js/meltingcharging.js

/**
 * Inisialisasi plugin Datepicker untuk elemen yang diberikan
 * @param {string} selector - ID elemen
 * @param {object} options - Opsi tambahan untuk plugin
 */
function initMyDatepicker(selector, options = {}) {
    // Gabungkan opsi default dengan opsi tambahan
    const config = Object.assign({
        format: 'yyyy-mm-dd',
        autoclose: true,
        orientation: 'bottom',
    }, options);

    $(selector).datepicker(config);
}

/**
 * Inisialisasi plugin Select2 untuk elemen yang diberikan
 * @param {string} selector - ID elemen
 * @param {object} options - Opsi tambahan untuk plugin
 */
function initMySelect2(selector, options = {}) {
    // Gabungkan opsi default dengan opsi tambahan
    const config = Object.assign({
        width: '100%',
        placeholder: $(selector).data('placeholder') || 'Select shift',
    }, options);

    $(selector).select2(config);
}

/**
 * [BARU] Inisialisasi tombol collapse/expand untuk filter
 */
function initFilterCollapse() {
    const $trigger = $('#filterIcon');
    const $target = $('#filterCollapse');

    // Hapus listener lama (jika ada) & tambahkan yang baru
    $trigger.off('click').on('click', function() {
        // Toggle class 'show' di target
        $target.toggleClass('show');

        // Ganti ikon berdasarkan status 'show'
        if ($target.hasClass('show')) {
            $(this).removeClass('ri-add-line').addClass('ri-subtract-line');
        } else {
            $(this).removeClass('ri-subtract-line').addClass('ri-add-line');
        }
    });
}