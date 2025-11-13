let dropDown = document.querySelectorAll('.drop-down');
let drop = document.querySelectorAll('.drop');

//dropdown js
dropDown.forEach(drop_item => drop_item.addEventListener('click', ()=>{
  let temp = drop_item.querySelector('.drop');
  
  drop.forEach(drop_menu =>{
     if(temp != drop_menu){
      drop_menu.classList.add('drop-inactive');
    }
    });
  temp.classList.toggle('drop-inactive');

  
}));


let accountBox = document.querySelector('.account-box');
document.querySelector('#user-btn').onclick = () =>{
  accountBox.classList.toggle('active');
}




// for(let i=0; i < dropDown.length; i++){
//   dropDown[i].addEventListener('click',  ()=>{
//     drop[i].classList.toggle('drop-inactive');

//   });
// }