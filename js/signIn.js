//Popup element for letting the user know that their account has been created
let create = document.getElementById("create");
//Popup element for letting the user know that their credentials were wrong
let fail = document.getElementById("fail");
//Popup element for letting the user know that there was a problem in connection
let error = document.getElementById("error");

let form = document.getElementById("credentials");
let usr = document.getElementById("usr");
let pwd = document.getElementById("pwd");
let subBtn = document.getElementById("submit-button");

let usrFull = false;
let pwdFull = false;

function sub_en_dis() {
    subBtn.disabled = !(usrFull && pwdFull);
}

(function() {
    const urlParams = new URLSearchParams(window.location.search);

    if (urlParams.get("created") === "ok") {
        create.style.display = "block";
    } 
    else if (urlParams.get("wrong") === "true") {
        create.style.display = "none";
        error.style.display = "none";
        fail.style.display = "block";
    } 
    else if (urlParams.get("error") === "true") {
        create.style.display = "none";
        fail.style.display = "none";
        error.style.display = "block";
    }

    usr_check();
    pwd_check();
})();

function usr_check() {
    usrFull = usr.value.length !== 0;
    sub_en_dis();
}

function pwd_check() {
    pwdFull = pwd.value.length >= 8;
    sub_en_dis();
}

function getPaths() {
    const path = window.location.pathname;

    if (path === "/web/") {
        return {
            success: "html/main.php",
            wrong: "html/signIn.php?wrong=true",
            error: "html/signIn.php?error=true"
        };
    }

    if (path.endsWith("/signIn.php")) {
        return {
            success: "main.php",
            wrong: "signIn.php?wrong=true",
            error: "signIn.php?error=true"
        };
    }

    return {
        success: "/web/html/main.php",
        wrong: "/web/html/signIn.php?wrong=true",
        error: "/web/html/signIn.php?error=true"
    };
}

form.addEventListener("submit", function(event) {
    event.preventDefault();

    const targ = event.target;
    const data = new FormData(targ);
    const paths = getPaths();

    fetch(targ.action, {
        method: targ.method,
        body: data
    })
    .then(response => {
        if (response.status === 200) {
            window.location.replace(paths.success);
        } 
        else if (response.status === 401) {
            window.location.replace(paths.wrong);
        } 
        else {
            window.location.replace(paths.error);
        }
    })
    .catch(error => {
        console.error(error);
        window.location.replace(paths.error);
    });
});

usr.oninput = usr_check;
pwd.oninput = pwd_check;