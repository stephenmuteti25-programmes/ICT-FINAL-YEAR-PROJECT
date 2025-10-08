document.addEventListener('DOMContentLoaded',function(){
  const form = document.getElementById('reportForm');
  if(form){
    form.addEventListener('submit', function(e){
      // Basic client-side check (server enforces rules)
      const desc = form.querySelector('textarea[name=description]').value || '';
      if(desc.length < 10){
        e.preventDefault();
        alert('Please provide a more detailed description (at least 10 characters).');
      }
    });
  }
});
