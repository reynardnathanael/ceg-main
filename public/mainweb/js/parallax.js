$(document).ready(function(){
    refreshBackground();
});

function refreshBackground() {
    let divElement = document.querySelector("body");
    let elemHeight = divElement.offsetHeight;
    $(".parallax").css("min-height", `${elemHeight}px`);
}

document.addEventListener("mousemove", parallax);
function parallax(e) {
    this.querySelectorAll('.layer').forEach(layer => {
        const speed = layer.getAttribute('data-speed');

        const x = (window.innerWidth - e.pageX * speed) / 200;
        const y = (window.innerHeight - e.pageY * speed) / 200;

        layer.style.transform = `translateX(${x}px) translateY(${y}px)`
    });
}