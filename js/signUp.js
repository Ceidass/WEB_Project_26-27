
//Form element
let form = document.getElementById("credentials");

//Failure popup
let fail = document.getElementById("fail");

//Submit button
let subBtn = document.getElementById("submit-button");

//Variables for Username input check
let usr = document.getElementById("usr");
let usr_val = document.getElementById("usr_val");
let usr_inval = document.getElementById("usr_inval");
let usr_touched = false;
let usr_ok = false; //Check variable for Submit button activation


//Variables for Fullname input check
let fname = document.getElementById("fname");
let fname_val = document.getElementById("fname_val");
let fname_inval = document.getElementById("fname_inval");
let fname_format = /\b\w+\s+\w+(\s+\w+)*\b/; //Regular expression for 2 or more words seperated by spaces
let fname_touched = false;
let fname_ok = false //Check variable for Submit button activation


//Variables for Telephonr input check
let tel = document.getElementById("tel");
let tel_val = document.getElementById("tel_val");
let tel_inval = document.getElementById("tel_inval");
let tel_format = /^69\d{8}$/; //Regular expression for a 10 digit number starting with 69
let digit_len = false;
let tel_touched = false;
let tel_ok = false;

//Variables for Email input check
let email = document.getElementById("email");
let email_val = document.getElementById("email_val");
let email_inval = document.getElementById("email_inval");
let email_format = /\S+@\S+\.\S+/; //Valid email form (regular expression)
let email_touched = false;
let email_ok = false; //Check variable for Submit button activation

//Variables for Password input check
let pwd = document.getElementById("pwd");
let pwd_val = document.getElementById("pwd_val");
let pwd_inval = document.getElementById("pwd_inval");
let pwd_touched = false;
let pwd_ok = false; //Check variable for Submit button activation
let pwd_info = document.getElementById("pwd_info")
	
let cap = false;
let num = false;
let sym = false;
let len = false;

//Regular expressions
let upCase = /[A-Z]/; //List of capital letter
let number = /[0-9]/; //List of numbers
let symbol1 = /[!-/]/; //Symbols list 1
let symbol2 = /[:-@]/; //Symbols list 2

//Function for password information
function info(){ //debug check fix
	console.log("info clicked");//debug
}

//Variables for Validate Password input
let pwd_rep = document.getElementById("pwd_rep");
let pwd_rep_val = document.getElementById("pwd_rep_val");
let pwd_rep_inval = document.getElementById("pwd_rep_inval");
let pwd_rep_touched = false;
let pwd_rep_ok = false;	//Check variable for Submit button activation


//Function for enable and disable Submit button
function sub_en_dis(){
	console.log(fname_ok)
	if(usr_ok && fname_ok && tel_ok && email_ok && pwd_ok && pwd_rep_ok){
		subBtn.disabled = false;
		console.log("Sign Up enable"); //debug
	}else{
		subBtn.disabled = true;
		console.log("Sign Up disable"); //debug
	}
}


//First Function to Run when we load the page
//This function checks if there is anything inside the Username and Email inputs
//and if there actually is , it checks if is valid
(function(){

	// But lets first check for parameters in the URL
	const queryString = window.location.search;
	const urlParams = new URLSearchParams(queryString);
	let prevFailExists = urlParams.has("fail");
	if(prevFailExists){
		let prevFail = urlParams.get("fail");
		if(prevFail == "true"){
			//Create failure popup
			fail.style.display = "block";
		}
	}


	if(usr.value.length != 0){
		let usr_ajax = new XMLHttpRequest();
            usr_ajax.onreadystatechange = function(){
                if (this.readyState == 4 && this.status == 200) {
                    console.log(this.responseText); //debug
                    let check = JSON.parse(this.responseText);
                    if(check.exists == true){
                        document.getElementById("usr_val").style.display = "none"; //Stop displaying the "valid" popup
                        document.getElementById("usr_inval").style.display = "none"; //Start displaying the "invalid" popup
						usr.style.borderColor = "red"; //Make input's border red
                        usr_ok = false;
                    }else{
                        document.getElementById("usr_inval").style.display = "none"; //Stop displaying the "invalid" popup
                        document.getElementById("usr_val").style.display = "initial"; //Start displaying the "valid" popup
						usr.style.borderColor = "green"; //Make input's border green
                        usr_ok = true;
                    }
                    
                }
            };
            usr_ajax.open("GET","../php/username_check.php?usr=" + usr.value,true);
            usr_ajax.send();
	}

	if(email.value.length != 0){
		if(!email_format.test(email.value) || email.value.length > 320){ //Checks if the email format is (not) in valid form
			document.getElementById("email_val").style.display = "none"; //Stop displaying the "valid" popup
			document.getElementById("email_inval").style.display = "none"; //Start displaying the "invalid" popup
			email.style.borderColor = "red"; //Make input's border red
			email_ok = false;
		}else{
			document.getElementById("email_inval").style.display = "none"; //Stop displaying the "valid" popup
			document.getElementById("email_val").style.display = "initial"; //Start displaying the "invalid" popup
			email.style.borderColor = "green"; //Make input's border green
			email_ok = true;
		}
	}
})();





function usr_check(showPopup){
	usr_touched = true;

	if(usr.value.length === 0){
		usr_val.style.display = "none";
		usr_inval.style.display = showPopup ? "block" : "none";
		usr.style.borderColor = "red";
		usr_ok = false;
		sub_en_dis();
		return;
	}

	let usr_ajax = new XMLHttpRequest();

	

	usr_ajax.onreadystatechange = function(){
		if(this.readyState == 4 && this.status == 200){
			let check = JSON.parse(this.responseText);

			if(check.exists == true){
				usr_val.style.display = "none";
				usr_inval.style.display = showPopup ? "block" : "none";
				usr.style.borderColor = "red";
				usr_ok = false;
			}else{
				usr_inval.style.display = "none";
				usr_val.style.display = "initial";
				usr.style.borderColor = "green";
				usr_ok = true;
			}

			sub_en_dis();
		}
	};

	usr_ajax.open("GET", "../php/username_check.php?usr=" + encodeURIComponent(usr.value), true);
	usr_ajax.send();
}

//This funtion runs if the user click on Fullname input
// Function for Fullname input validation
function fname_check(showPopup){
	fname_touched = true;

	let valid = fname_format.test(fname.value) && fname.value.length <= 100;

	if(fname.value.length === 0){
		fname_val.style.display = "none";
		fname_inval.style.display = showPopup ? "block" : "none";
		fname.style.borderColor = "red";
		fname_ok = false;
	}
	else if(!valid){
		fname_val.style.display = "none";
		fname_inval.style.display = showPopup ? "block" : "none";
		fname.style.borderColor = "red";
		fname_ok = false;
	}
	else{
		fname_inval.style.display = "none";
		fname_val.style.display = "initial";
		fname.style.borderColor = "green";
		fname_ok = true;
	}

	sub_en_dis();
}

//This funtion runs if the user click on Telephone input
function tel_check(showPopup){
	tel_touched = true;

	let valid = tel_format.test(tel.value);

	if(tel.value.length === 0){
		tel_val.style.display = "none";
		tel_inval.style.display = showPopup ? "block" : "none";
		tel.style.borderColor = "red";
		tel_ok = false;
	}
	else if(!valid){
		tel_val.style.display = "none";
		tel_inval.style.display = showPopup ? "block" : "none";
		tel.style.borderColor = "red";
		tel_ok = false;
	}
	else{
		tel_inval.style.display = "none";
		tel_val.style.display = "initial";
		tel.style.borderColor = "green";
		tel_ok = true;
	}

	sub_en_dis();
}

//This function runs if the user click on Email input
function email_check(showPopup){
	email_touched = true;

	let valid = email_format.test(email.value) && email.value.length <= 320;

	if(email.value.length === 0){
		email_val.style.display = "none";
		email_inval.style.display = showPopup ? "block" : "none";
		email.style.borderColor = "red";
		email_ok = false;
	}
	else if(!valid){
		email_val.style.display = "none";
		email_inval.style.display = showPopup ? "block" : "none";
		email.style.borderColor = "red";
		email_ok = false;
	}
	else{
		email_inval.style.display = "none";
		email_val.style.display = "initial";
		email.style.borderColor = "green";
		email_ok = true;
	}

	sub_en_dis();
}

function pwd_check(showPopup){
	pwd_touched = true;

	cap = upCase.test(pwd.value);
	num = number.test(pwd.value);
	sym = symbol1.test(pwd.value) || symbol2.test(pwd.value);
	len = pwd.value.length >= 8;

	let valid = cap && num && sym && len;

	if(valid){
		pwd_inval.style.display = "none";
		pwd_val.style.display = "initial";
		pwd.style.borderColor = "green";
		pwd_ok = true;
	}else{
		pwd_val.style.display = "none";
		pwd_inval.style.display = showPopup ? "block" : "none";
		pwd.style.borderColor = "red";
		pwd_ok = false;
	}

	sub_en_dis();
}

//This functions runs if the user click on Password input
function pwd_rep_check(showPopup){
	pwd_rep_touched = true;

	let valid = pwd_ok && pwd_rep.value.length !== 0 && pwd_rep.value === pwd.value;

	if(valid){
		pwd_rep_inval.style.display = "none";
		pwd_rep_val.style.display = "initial";
		pwd_rep.style.borderColor = "green";
		pwd_rep_ok = true;
	}else{
		pwd_rep_val.style.display = "none";

		if(pwd_rep.value !== pwd.value && pwd_rep.value.length !== 0){
			pwd_rep_inval.style.display = showPopup ? "block" : "none";
		}else{
			pwd_rep_inval.style.display = "none";
		}

		pwd_rep.style.borderColor = "red";
		pwd_rep_ok = false;
	}

	sub_en_dis();
}

function hideAllInvalids() {
	usr_inval.style.display = "none";
	fname_inval.style.display = "none";
	tel_inval.style.display = "none";
	email_inval.style.display = "none";
	pwd_inval.style.display = "none";
	pwd_rep_inval.style.display = "none";
}


//--------------------------------------
// FOCUS EVENTS
//--------------------------------------

usr.addEventListener("focus", function(){
	hideAllInvalids();

	if(usr_touched && !usr_ok){
		usr_check(true);
	}
});

fname.addEventListener("focus", function(){
	hideAllInvalids();

	if(fname_touched && !fname_ok){
		fname_check(true);
	}
});

tel.addEventListener("focus", function(){
	hideAllInvalids();

	if(tel_touched && !tel_ok){
		tel_check(true);
	}
});

email.addEventListener("focus", function(){
	hideAllInvalids();

	if(email_touched && !email_ok){
		email_check(true);
	}
});

pwd.addEventListener("focus", function(){
	hideAllInvalids();

	if(pwd_touched && !pwd_ok){
		pwd_check(true);
	}
});

pwd_rep.addEventListener("focus", function(){
	hideAllInvalids();

	if(pwd_rep_touched && !pwd_rep_ok){
		pwd_rep_check(true);
	}
});


//--------------------------------------
// INPUT EVENTS
//--------------------------------------

usr.addEventListener("input", function(){
	usr_check(true);
});

fname.addEventListener("input", function(){
	fname_check(true);
});

tel.addEventListener("input", function(){
	tel_check(true);
});

email.addEventListener("input", function(){
	email_check(true);
});

pwd.addEventListener("input", function(){
	pwd_check(true);
	pwd_rep_check(false);
});

pwd_rep.addEventListener("input", function(){
	pwd_check(false);
	pwd_rep_check(true);
});


// BLUR EVENTS
// leaving input:
// hide popup but keep border

//USERNAME
usr.addEventListener("blur", function(){
	usr_check(false);
});

//FULLNAME
fname.addEventListener("blur", function(){
	fname_check(false);
});

tel.addEventListener("blur", function(){
	tel_check(false);
});

//EMAIL
email.addEventListener("blur", function(){
	email_check(false);
});

//PASSWORD
pwd.addEventListener("blur", function(){
	pwd_check(false);
});

//PASSWORD REPEAT
pwd_rep.addEventListener("blur", function(){
	pwd_rep_check(false);
});

form.addEventListener("submit", function(event){
	event.preventDefault();

	const targ = event.target;
	let data = new FormData(targ);

	data.delete("password_validate");

	fetch(targ.action,{
		method: targ.method,
		body: data
	})
	.then(response => {
		if(response.status == 201){
			window.location.replace("signIn.php?created=ok");
		}else{
			window.location.replace("../html/signUp.php?fail=true");
		}
	});
});