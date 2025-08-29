$(function(){

  // Back to top
  $(window).on('scroll', function(){
    if($(this).scrollTop()>200){ $('#backToTop').fadeIn(); }
    else { $('#backToTop').fadeOut(); }
  });
  $('#backToTop').on('click', function(e){
    e.preventDefault();
    $('html, body').animate({scrollTop:0}, 300);
  });

  // Sidebar toggle
  $('#sidebarToggle').on('click', function(){
    $('.sidebar').toggleClass('show');
  });

  // Close sidebar when clicking outside (mobile)
  $(document).on('click', function(e){
    if($(window).width()<=992){
      if(!$(e.target).closest('.sidebar, #sidebarToggle').length){
        $('.sidebar').removeClass('show');
      }
    }
  });

  // Active state for nav-link by current route path
  var currentPath = window.location.pathname.replace(/\/$/,"");
  $('.sidebar .nav-link').each(function(){
    var href = ($(this).attr('href')||'').replace(/\/$/,"");
    if(href && href===currentPath){ $(this).addClass('active'); }
  });

});
