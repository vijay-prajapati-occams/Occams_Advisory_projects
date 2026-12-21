document.addEventListener('DOMContentLoaded', () => {

    // animation for occmas  logo 
    anime({
        targets: '.logo',
        translateX: [-200, 0],
        easing: 'easeInOutQuad',
        // easing:'linear', 
        delay: 500,
        opacity: [0, 1],
        // scale: 2,
        // rotate: '1turn',
    })
    // animation for indisvidual page banner 
    // anime({
    //     targets: '.teams-details-banner-img, .teams-dtal-head',
    //     translateX: [-0, 1],
    //     easing: 'linear',
    //     opacity: [0, 1],
    //     scale: [0, 1],
    // })

    // animation for nav items 
    anime({
        targets: '.navi a',
        translateY: [-50, 0],
        easing: 'easeInOutQuad',
        delay: 500,
        opacity: [0, 1],
    })
    anime({
        targets: '.navi button',
        translateY: [-50, 0],
        easing: 'easeInOutQuad',
        delay: 500,
        opacity: [0, 1],
    })
    // podcast details page animation 

    anime({
        targets: '.podcast-date',
        translateX: [-30, 0],
        easing: 'easeInOutQuad',
        delay: 100,
        opacity: [0, 1],
    })
    anime({
        targets: '.podcast-details-title',
        translateX: [100, 0],
        easing: 'easeInOutQuad',
        delay: 200,
        opacity: [0, 1],
    })
    anime({
        targets: '.pod-detail-share img',
        translateY: [-80, 0],
        easing: 'easeInOutQuad',
        delay: 100,
        opacity: [0, 1],
    })
    anime({
        targets: '.podcast-detail-image',
        translateX: [-100, 0],
        easing: 'easeInCubic',
        delay: 600,
        // scale:[0,1],
        opacity: [0, 1],
        duration: 1000,
    })
})


// aos:in 

// animation on scroll  

// document.addEventListener('aos:out', ({ detail }) => {
//     console.log('animated in', detail);

//     anime({
//         targets: '.rnd-history-margin',
//         translateX: [-1000, 0],
//         easing: 'easeInOutQuad',
//         delay: 600,
//         scale:[0,1],
//         opacity: [0, 1],
//         duration: 2000,
//          rotate: '10turn',
//     });
// });

// Text animation 

// animation teams banner text 
document.addEventListener('DOMContentLoaded', function () {

    const text = document.querySelector('.banner-text');

    // Split each letter into a span
    text.innerHTML = text.textContent.replace(/\S/g, "<span>$&</span>");

    // Anime.js animation
    anime.timeline({
        loop: false
    })
        // .add({
        //     targets: '.banner-text span, .teams-dtal-head',
        //     translateY: [-600, 0],
        //     scale:[10,1],
        //     opacity:[0,1],
        //     easing:"easeOutExpo",
        //     duration:1500,
        //     delay: anime.stagger(100),
        // })
        // .add({
        //     targets: '.banner-text span',
        //     translateX: [0, -1000],
        //     scale:[1,1],
        //     opacity:[1,0],
        //     easing:"easeOutExpo",
        //     duration:2000,
        //     delay: anime.stagger(100),
        // })

        // .add({
        //     targets: '.banner-text span',
        //     translateX: [-1000,0],
        //     scale:[1,1],
        //     opacity:[0,1],
        //     easing:"easeOutExpo",
        //     duration:2000,
        //     delay: anime.stagger(100),
        // })
        .add({
            targets: '.banner-text span',
            translateX: [1000, 0],
            scale: [1, 1],
            opacity: [0, 1],
            easing: "easeOutExpo",
            duration: 2000,
            delay: anime.stagger(100),
        })
});

// new rnd page 
// document.addEventListener('DOMContentLoaded', function() {
//     const rndText = document.querySelector(".rnd-text");
   
//     rndText.innerHTML = rndText.textContent.replace(/\S/g, "<span>$&</span>");


//     anime.timeline({
//         loop: false
//     })

//     .add({
//         targets: '.rnd-text span',
//         translateX: [1000, 0],
//         scale: [1, 1],
//         opacity: [0, 1],
//         easing: "easeOutExpo",
//         duration: 2000,
//         delay: anime.stagger(100),
//     })
// })

