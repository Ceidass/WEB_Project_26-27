// // Check if there is an active session and redirect to the Main page
// fetch("/web/php/session_check.php")
// .then(response => response.json())
// .then(data => {
// 	if(data.loggedIn){
// 		if(window.location.href == "http://localhost/web/"){
// 			window.location.replace("html/main.php");
// 		}else if(window.location.href.includes("http://localhost/web/html/signIn.php")){
// 			window.location.replace("main.php");
// 		}else if(window.location.href.includes("http://localhost/web/html/signUp.php")){
// 			window.location.replace("main.php");    
//         }
//     }
// });