let searchForm = document.querySelector('.search-form');

document.querySelector('#search-btn').onclick = () =>{
    searchForm.classList.toggle('active');
      
    cart.classList.remove('active');
    loginForm.classList.remove('active');
    navbar.classList.remove('active');
}
 
let cart = document.querySelector('.shopping-cart');

document.querySelector('#cart-btn').onclick = () =>{
    cart.classList.toggle('active');
    
    searchForm.classList.remove('active');
    loginForm.classList.remove('active');
    navbar.classList.remove('active');
}

let loginForm = document.querySelector('.login-form');

document.querySelector('#login-btn').onclick = () =>{
    loginForm.classList.toggle('active');
   
    searchForm.classList.remove('active');
    cart.classList.remove('active');
    navbar.classList.remove('active');
}


 


var swiper = new Swiper(".plants-slider", {
	loop:true,
	centeredSlides: true,
	autoplay: {
	  delay: 9500,
	  disableOnInteraction: false,
	},
	breakpoints: {
	  0: {
		slidesPerView: 1,
	  },
	  768: {
		slidesPerView: 2,
	  },
	  1024: {
		slidesPerView: 3,
	  },
	},
  });
