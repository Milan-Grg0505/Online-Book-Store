let decrement = document.querySelectorAll('.decrement');
let increment = document.querySelectorAll('.increment');
let display_quantity = document.querySelectorAll('.display_quantity');


for(let i=0;i<decrement.length;i++){

increment[i].onclick = () =>{
  display_quantity[i].value = parseInt(display_quantity[i].value) + 1;
}


decrement[i].onclick = () =>{

    display_quantity[i].value = parseInt(display_quantity[i].value) - 1;
 
}
}


