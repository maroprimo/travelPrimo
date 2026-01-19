jQuery(function ($) {
  $('.dropdown-toggle').on('click', function (e) {
    if ($(window).width() > 991) {
      e.preventDefault();
      $(this).next('.dropdown-menu').toggleClass('show');
    }
  });

  $(document).on('click', function (e) {
    if (!$(e.target).closest('.navbar').length) {
      $('.dropdown-menu').removeClass('show');
    }
  });
});
