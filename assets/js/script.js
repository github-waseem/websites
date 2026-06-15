function updateClock(){

    const now = new Date();

    const dateOptions = {
        day:'2-digit',
        month:'short',
        year:'numeric'
    };

    const dateElement = document.getElementById('clockDate');
    const timeElement = document.getElementById('clockTime');

    if(!dateElement || !timeElement){
        return;
    }

    dateElement.innerHTML =
        "🗓️ " +
        now.toLocaleDateString('en-GB', dateOptions);

    timeElement.innerHTML =
        "🕒 " +
        now.toLocaleTimeString();

}

updateClock();
setInterval(updateClock,1000);