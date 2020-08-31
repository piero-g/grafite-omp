$('.button_exp').on('keypress click', function(){
  target_name = $(this).attr('id').split('-')[1];
  target_id = '#exp-'.concat(target_name);
  $(target_id).slideToggle();
});
