window.onload = function() { 


    const head = new XMLHttpRequest();
    head.onload = function () {
      document.getElementById("head").innerHTML += this.responseText;
    };
    head.open("GET", "./html-head.html");
    head.send();

    const header = new XMLHttpRequest();
    header.onload = function () {
      document.getElementById("header").innerHTML = this.responseText;
    };
    header.open("GET", "./menu.html");
    header.send();
/*

    const homeSocial = new XMLHttpRequest();
    homeSocial.onload = function () {
      document.getElementById("home-social").innerHTML = this.responseText;
    };
    homeSocial.open("GET", "./home-social.html");
    homeSocial.send();
*/
    const footer = new XMLHttpRequest();
    footer.onload = function () {
      document.getElementById("footer").innerHTML = this.responseText;
    };
    footer.open("GET", "./footer.html");
    footer.send();

}
