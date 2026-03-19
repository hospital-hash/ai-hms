/**
 *  Document   : theme-color.js
 *  Author     : redstar
 *  Description: Core script to handle the entire theme and core functions
 *
 **/

jQuery(document).ready(function() {
   jQuery(document).on("click",".sidebar-theme a",function() {
	   var sidebar_color = jQuery(this).attr('data-theme')+"-sidebar-color";
	   jQuery( "body" ).removeClass( "white-sidebar-color dark-sidebar-color blue-sidebar-color indigo-sidebar-color green-sidebar-color red-sidebar-color cyan-sidebar-color" );
	   jQuery( "body" ).addClass( sidebar_color );
   });
   jQuery(document).on("click",".logo-theme a",function() {
	   var logo_color = jQuery(this).attr('data-theme');
	   jQuery( "body" ).removeClass( "logo-white logo-dark logo-blue logo-indigo logo-red logo-cyan logo-green" );
	   jQuery( "body" ).addClass( logo_color );
   });
   jQuery(document).on("click",".header-theme a",function() {
	   var header_color = jQuery(this).attr('data-theme');
	   jQuery( "body" ).removeClass( "header-white header-dark header-blue header-indigo header-red header-cyan header-green" );
	   jQuery( "body" ).addClass( header_color );
   });
});


















$(document).on('keyup','#date-input', function(){
	ageCalculate()
})
const months = [31,28,31,30,31,30,31,31,30,31,30,31];
function ageCalculate(){
    let today = new Date();
    let inputDate = new Date(document.getElementById("date-input").value);
    let birthMonth,birthDate,birthYear;
    let birthDetails = {
        date:inputDate.getDate(),
        month:inputDate.getMonth()+1,
        year:inputDate.getFullYear()
    }
    let currentYear = today.getFullYear();
    let currentMonth = today.getMonth()+1;
    let currentDate = today.getDate();

    leapChecker(currentYear);

    if(
        birthDetails.year > currentYear ||
        ( birthDetails.month > currentMonth && birthDetails.year == currentYear) || 
        (birthDetails.date > currentDate && birthDetails.month == currentMonth && birthDetails.year == currentYear)
    ){
        alert("Not Born Yet");
        displayResult("-","-","-");
        return;
    }

    birthYear = currentYear - birthDetails.year;

    if(currentMonth >= birthDetails.month){
        birthMonth = currentMonth - birthDetails.month;
    }
    else{
        birthYear--;
        birthMonth = 12 + currentMonth - birthDetails.month;
    }

    if(currentDate >= birthDetails.date){
        birthDate = currentDate - birthDetails.date;
    }
    else{
        birthMonth--;
        let days = months[currentMonth - 2];
        birthDate = days + currentDate - birthDetails.date;
        if(birthMonth < 0){
            birthMonth = 11;
            birthYear--;
        }
    }
    displayResult(birthDate,birthMonth,birthYear);
}

function displayResult(bDate,bMonth,bYear){
    // document.getElementById("years").textContent = bYear;
    // document.getElementById("months").textContent = bMonth;
    // document.getElementById("days").textContent = bDate;
	$('#no_of_days').val(bDate);
	$('#no_of_month').val(bMonth);
	$('#no_of_year').val(bYear);
    console.log('days '+bDate+' month '+bMonth+' year '+bYear);
}

function leapChecker(year){
    if(year % 4 == 0 || (year % 100 == 0 && year % 400 == 0)){
        months[1] = 29;
    }
    else{
        months[1] = 28;
    }
}




























// (function(){
// 	// Declare global variable
// 	var elem = document.getElementById('patient_dob'),
// 		age  = document.getElementById('age');
// 	// Step to step
// 	// Step 01: declare input events (change)
// 	elem.addEventListener("change", function(){
// 	  if (checkInput(elem.value)){
// 		var ageCount = calculateAge(parseDate(elem.value), new Date());
// 		// alert(ageCount);
// 		elem.style.borderColor = '#44b2f8';
// 		elem.style.boxShadow = '0px 0px 4px green';
// 		age.innerHTML = ageCount[0] + ' years old and ' + ageCount[1] + ' days';
// 		age.classList.remove('wrong');
// 		age.classList.add('success');
// 	  } else {
// 		elem.style.borderColor = 'red';
// 		elem.style.boxShadow = '0px 0px 4px red';
// 		age.innerHTML = 'Please enter the correct syntax';
// 		age.classList.remove('success');
// 		age.classList.add('wrong');
// 	  } 
// 	}, false);
	
// 	// Step 02: Check input is not undifined & correct syntax
// 	function checkInput(textDate){
// 	  var getTextDate = textDate;
// 	  if(getTextDate == '') {
// 		// If input when change is empty => result return true (NaN)
// 		return true;
// 	  } else {
		
// 		// Declare regular expression 
// 		var regularDate = /^(\d{1,2})(\/|-)(\d{1,2})(\/|-)(\d{4})$/;
// 		// Search regular expression and return Array
// 		// it's return every elem ( ex: 27/12/1992 => array [27/12/1992,27,/,12,/,1992] )
// 		var matchArray = getTextDate.match(regularDate); // is format OK?
// 		if (matchArray == null) {
// 		  // When input center is Alpha return false -Please enter the correct syntax-
// 		  return false;
// 		} else {
		  
// 		  // Checks for dd/mm/yyyy format.
// 		  var matchDay = matchArray[1];
// 		  var matchMonth = matchArray[3];
// 		  var matchYear = matchArray[5];
// 		  // Check input year large year now3
// 		  if(new Date(matchYear).getFullYear() >= new Date().getFullYear()) {
// 			return false;
// 		  }
// 		  if (matchDay > 31 || matchDay < 1) {
// 			return false;
// 		  } else if (matchMonth > 12 || matchMonth < 1) {
// 			return false;
// 		  } else if ((matchMonth == 2 || matchMonth == 4 || matchMonth == 6 || matchMonth == 9 || matchMonth == 11) && matchDay == 31) {
// 			return false;
// 		  } else if (matchMonth == 2) {
// 			var isleap = (matchYear % 4 == 0 && (matchYear % 100 != 0 || matchYear % 400 == 0));
// 			if (matchDay > 29 || (matchDay == 29 && !isleap)) {
// 			 return false; 
// 			} else {}
// 		  } 
// 		} 
// 	  }
// 	  return true; 
// 	}
// 	// Step 03: convert value from input(string) to format date dd/mm/yyyy
// 	function parseDate(stringText){
// 	  var formatText = stringText.split('/');
// 	  return new Date(formatText[2], (formatText[1] - 1), formatText[0]);
// 	}
// 	// Step 04: call function calculate (result how old years & date)
// 	function calculateAge(DateFromInput, DateNow){
// 	  var oneDay = 24*60*60*1000; // hours*minutes*seconds*milliseconds
// 	  var age = Math.round(Math.abs((DateFromInput.getTime() - DateNow.getTime())/(oneDay)));
// 	  var resultYear = Math.ceil(age / 365) - 1;
// 	  var resultDay = age - (resultYear*365);
// 	  var resultage = [];
// 	  resultage.push(resultYear, resultDay);
// 	  return resultage;
	  
// 	}
	
//   })();





































