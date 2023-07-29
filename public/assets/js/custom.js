$(function() {
    $('[data-toggle="tooltip"]').tooltip();
  
    getCurrentTime();
    setInterval(getCurrentTime, 1000);
   
});
function getCurrentTime() {
    const now = Date.now();
    var formated_date = new Date(now).toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric' })
    const performanceTime = performance.now();
    const accurateTimestamp = now + performanceTime % 1000;
  
    const dateObj = new Date(accurateTimestamp);
    const hours = dateObj.getHours();
    const minutes = dateObj.getMinutes();
    const seconds = dateObj.getSeconds();
  
    const amPm = hours >= 12 ? 'PM' : 'AM';
    const formattedHours = hours % 12 || 12; 
  
    const formattedTime = `${padZero(formattedHours)}:${padZero(minutes)} ${amPm}`;
    
    document.getElementById('current-time').textContent = formated_date+" "+formattedTime;
   
  }
  
  function padZero(value) {
    return value.toString().padStart(2, '0');
  }
function baseUrlAction(){
    return location.protocol + "//" + location.host + "";
}
function error_alert(message, type){
    var row="";
    row += '<div class="alert alert-custom alert-notice alert-light-'+type+' fade show mb-5" role="alert">'; 
    row += '<div class="alert-icon"><i class="flaticon-warning"></i></div>';
    row += '<div class="alert-text">'+message+'</div>';
    row += '<div class="alert-close">';
        row += '<button type="button" class="close" data-dismiss="alert" aria-label="Close">';
            row += '<span aria-hidden="true"><i class="ki ki-close"></i></span>';
        row += '</button>';
    row += '</div>';
    return row;
}


