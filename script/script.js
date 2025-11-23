let searchForm = document.querySelector('.search-form');

document.querySelector('#search-btn').onclick = () =>{
    searchForm.classList.toggle('active');
      registerForm.classList.remove('active');
    cart.classList.remove('active');
    loginForm.classList.remove('active');
    navbar.classList.remove('active');
}
 
let cart = document.querySelector('.shopping-cart');

document.querySelector('#cart-btn').onclick = () =>{
    cart.classList.toggle('active');
      registerForm.classList.remove('active');
    searchForm.classList.remove('active');
    loginForm.classList.remove('active');
    navbar.classList.remove('active');
}

let loginForm = document.querySelector('.login-form');

document.querySelector('#login-btn').onclick = () =>{
    loginForm.classList.toggle('active');
    registerForm.classList.remove('active');
    searchForm.classList.remove('active');
    cart.classList.remove('active');
    navbar.classList.remove('active');
}


let registerForm = document.querySelector('.register-form-container');

document.querySelector('#register-btn').onclick = () =>{
  registerForm.classList.toggle('active');
}

document.querySelector('#close-login-btn').onclick = () =>{
  registerForm.classList.remove('active');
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
