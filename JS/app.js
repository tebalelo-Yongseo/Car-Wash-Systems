
//customer form
const customerForm = document.querySelector("#customer-form");


const customerName = document.querySelector("#customer-name");
const customerPhone = document.querySelector("#customer-phone");
const customerEmail = document.querySelector("#customer-email");

const customerMessage = document.querySelector("#customer-message");


//revenue
let completedRevenue = 0;

const revenueDisplay = document.querySelector("#completed-revenue");

revenueDisplay.textContent = "R" + completedRevenue.toFixed(2);





customerForm.addEventListener("submit", function(event){

    event.preventDefault();

   
if(customerName.value.trim() === ""){
   
    customerMessage.textContent = "Please enter customer's name";
    return;
}

    
if(customerPhone.value.trim() === ""  || customerEmail.value.trim() === ""){
   
    customerMessage.textContent = "Please enter customer's phone and email";
    return;
}


    customerMessage.textContent =
        "customer added:  " + customerName.value;


});



//vehicle form
const vehicleForm = document.querySelector("#vehicle-form");

const vehicleCustomer = document.querySelector("#vehicle-customer");
const registrationNumber = document.querySelector("#registration-number");
const vehicleMake = document.querySelector("#vehicle-make");
const vehicleModel = document.querySelector("#vehicle-model");

const vehicleMessage = document.querySelector("#vehicle-message");


vehicleForm.addEventListener("submit", function(event){
     
    event.preventDefault();


    vehicleMessage.textContent =
          "Vehicle added: " + 
          registrationNumber.value + "-" +
          vehicleMake.value + " " +
          vehicleModel.value;

});

//service form
const serviceForm = document.querySelector("#service-form");

const serviceName = document.querySelector("#service-name");
const serviceDescription = document.querySelector("#service-description");
const servicePrice = document.querySelector("#service-price");

const serviceMessage = document.querySelector("#service-message");


serviceForm.addEventListener("submit", function(event){
       
    event.preventDefault();


    const servicePrice = Number(bookingService.value);



    serviceMessage.textContent = 
        "Service added: " +
        serviceName.value +
        " - R" +
        servicePrice.value;


});


// booking form
const bookingForm = document.querySelector("#booking-form");

const bookingCustomer = document.querySelector("#booking-customer");
const bookingVehicle = document.querySelector("#booking-vehicle");
const bookingService = document.querySelector("#booking-service");
const bookingDate = document.querySelector("#booking-date");
const bookingTime = document.querySelector("#booking-time");

const bookingMessage =document.querySelector("#booking-message");


bookingForm.addEventListener("submit", function(event){

       event.preventDefault();

    const servicePrice = Number(bookingService.value);   
    
    const today = new Date().toISOString().split("T")[0];

       if(bookingDate.value < today){

        bookingMessage.textcontent = " Please select today or future date";
        return;

       }

       bookingMessage.textContent =
          "Booking created for " +
          bookingCustomer.options[bookingCustomer.selectedIndex].text +
          " | " +
          bookingVehicle.options[bookingVehicle.selectedIndex].text + 
          " | " +
          bookingService.options[bookingService.selectedIndex].text +
          " | " +
          bookingDate.value +
          " at " +
          bookingTime.value;

   const bookingStatus = "";

   const bookingItem = document.createElement("li"); 
   const bookingDetails = document.createElement("div");
  
        bookingDetails.textContent = 
        `${bookingCustomer.options[bookingCustomer.selectedIndex].text} | ` +
        `${bookingVehicle.options[bookingVehicle.selectedIndex].text} | ` +
        `${bookingService.options[bookingService.selectedIndex].text} | ` +
        `${bookingDate.value} at ${bookingTime.value} | `;

        
   const bookingStatusLabel =document.createElement("span");
      bookingStatusLabel.textContext = "Status: Pending";


  const statusSelect = document.createElement("select");
  const statuses = ["Pending","In Progress", "Completed"];

      statuses.forEach(function(status){
       const option = document.createElement("option");
       option.value = status;
       option.textContent = status;
       statusSelect.appendChild(option);
      });


   
   
  let revenueCounted =  false;    


  statusSelect.addEventListener("change", function(){
        
    bookingStatusLabel.textContext = "Status: " + statusSelect.value;

    if(statusSelect.value === "Completed" && !revenueCounted){

        completedRevenue += servicePrice;
 
    }else if(statusSelect.value !== "Completed" && revenueCounted){

        completedRevenue -= servicePrice;
        revenueCounted = false;

    }

    revenueDisplay.textContent = "R"  + completedRevenue.toFixed(2);

});    


      bookingItem.appendChild(bookingDetails);
      bookingItem.appendChild(bookingStatusLabel);
      bookingItem.appendChild(statusSelect);      

 document.querySelector("#booking-list").appendChild(bookingItem);

});






console.log(bookingForm);
console.log(customerForm);
console.log(vehicleForm);
console.log(serviceForm);