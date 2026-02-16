<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Company Profile SaaS') }}</title>
    <link rel="stylesheet" href="./style.css">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/glightbox/dist/css/glightbox.min.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>

</head>
<body>
<div class="mobile-wrapper">

    <div class="container-fluid bor-lin mt-2 ">
        <div class="row navv-roww">
            <div class="col-8 col-md-6 nav-left">
                <img src="./clarionlogo.svg" alt="">
            </div>
            <div class="col-2 col-md-6 nav-right text-end d-flex justify-content-end">
                <div class="menu-box">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>
            </div>
        </div>
    </div>
    <div class="container-fluid bor-lin mt-2">
        <div class="slider ">
            <div class="slider__inner">
                <div class="slider__item">
                    <div class="slider__item-container">
                        <img src="./profile1-mockup.png" class="slider__item-img"/>
                        <div class="slider__item-datas">
                        
                        </div>
                    </div>
                </div>
                <div class="slider__item">
                    <div class="slider__item-container">
                        <img src="./profile2-mockup.png" class="slider__item-img"/>
                        <div class="slider__item-datas">
                        
                        </div>
                    </div>
                </div>
                <div class="slider__item">
                    <div class="slider__item-container">
                        <img src="./profile3-mockup.png" class="slider__item-img"/>
                        <div class="slider__item-datas">
                        
                        </div>
                    </div>
                </div>
                <div class="slider__item">
                    <div class="slider__item-container">
                        <img src="./profile1-mockup.png" class="slider__item-img"/>
                        <div class="slider__item-datas">
                        
                        </div>
                    </div>
                </div>
                <div class="slider__item">
                    <div class="slider__item-container">
                        <img src="./profile2-mockup.png" class="slider__item-img"/>
                        <div class="slider__item-datas">
                        
                        </div>
                    </div>
                </div>
                <div class="slider__item">
                    <div class="slider__item-container">
                        <img src="./profile3-mockup.png" class="slider__item-img"/>
                        <div class="slider__item-datas">
                        
                        </div>
                    </div>
                </div>
                <div class="slider__item">
                    <div class="slider__item-container">
                        <img src="./profile1-mockup.png" class="slider__item-img"/>
                        <div class="slider__item-datas">
                        
                        </div>
                    </div>
                </div>
                <div class="slider__item">
                    <div class="slider__item-container">
                        <img src="./profile2-mockup.png" class="slider__item-img"/>
                        <div class="slider__item-datas"> 
                        </div>
                    </div>
                </div>
                <div class="slider__controls d-none"></div>
            </div>
        </div>
    </div>
</div>


<!-- Bootstrap JS -->

<script src="https://cdn.jsdelivr.net/npm/glightbox/dist/js/glightbox.min.js"></script> 
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.12.1/js/all.min.js"></script>


<script>
    const lightbox = GLightbox({
        selector: '.glightbox',
        touchNavigation: true,
        loop: true,
        zoomable: true
    });
</script> 

<script>

    class Carousel {
    constructor(params) {
        this.carouselContainer = params.container;
        this.controlsContainer = params.controlsContainer;
        this.controlsClassName = this.controlsContainer.className
        this.displayControls = params.displayControls;
        this.carouselControls = ['previous', 'next'];
        this.carouselArray = [...params.items];
        this.classNameItem = this.carouselArray[0].className;
        this.carouselLength = this.carouselArray.length;
        this.textControls = params.textControls;
        this.autoplay = params.autoplay;
        this.autoplayTime = params.autoplayTime;
        this.setParams()
    }
    
        getCurrentState() {
        const selectedItem = this.carouselContainer.querySelector(`.${this.classNameItem}-selected`);
        const previousSelectedItem = this.carouselContainer.querySelector(`.${this.classNameItem}-previous`);
        const nextSelectedItem = this.carouselContainer.querySelector(`.${this.classNameItem}-next`);
        const firstCarouselItem = this.carouselContainer.querySelector(`.${this.classNameItem}-first`);
        const lastCarouselItem = this.carouselContainer.querySelector(`.${this.classNameItem}-last`);

        var indexLastCarouselItem = parseInt(lastCarouselItem.getAttribute('data-index'))
        var indexFirstCarouselItem = parseInt(firstCarouselItem.getAttribute('data-index'))
        var indexDownCarouselItem = indexFirstCarouselItem - 1
        var indexUpCarouselItem = indexLastCarouselItem + 1

        const  downCommingCarouselItem = this.carouselContainer.querySelector(`.${this.classNameItem}[data-index='${indexDownCarouselItem}']`);
        const  upCommingCarouselItem = this.carouselContainer.querySelector(`.${this.classNameItem}[data-index='${indexUpCarouselItem}']`);
        
        return [selectedItem, previousSelectedItem, nextSelectedItem, firstCarouselItem, lastCarouselItem,downCommingCarouselItem, upCommingCarouselItem, indexDownCarouselItem, indexUpCarouselItem]
    }

    //init all params
    setParams() {
        
        this.setInitialState();
        this.setControls();
        this.onTouch();
        
        if(this.displayControls) {
        this.useControls();
        }
        if(this.autoplay) {
            setInterval( function(){ this.setCurrentState( this.controlsContainer.childNodes[1], this.getCurrentState())}.bind(this), this.autoplayTime)
        }
    }
    
    // Construct the carousel controls
    setControls() {
        this.carouselControls.forEach((control, index) => {
        this.controlsContainer.appendChild(document.createElement('button')).className = `${this.controlsClassName}-${control}`;
        });
        if(this.displayControls) {
        !!this.controlsContainer.childNodes[0] ? this.controlsContainer.childNodes[0].insertAdjacentHTML('beforeend', this.textControls[0]) : null;
        !!this.controlsContainer.childNodes[1] ? this.controlsContainer.childNodes[1].insertAdjacentHTML('beforeend', this.textControls[1]) : null;
        }
    
    } 
    
    // Assign initial css classes and attribute for each items
    setInitialState() {
        this.carouselArray.forEach((item,index) => {
        item.setAttribute('data-index', index)
        })
        this.carouselArray[0].classList.add(`${this.classNameItem}-first`);
        this.carouselArray[1].classList.add(`${this.classNameItem}-previous`);
        this.carouselArray[2].classList.add(`${this.classNameItem}-selected`);
        this.carouselArray[3].classList.add(`${this.classNameItem}-next`);
        this.carouselArray[4].classList.add(`${this.classNameItem}-last`);
    }

    // Update the order state of the carousel with css classes
    setCurrentState(target, [selected, previous, next, first, last, downComming, upComming, downIndex, upIndex]) {

        selected.classList.remove(`${this.classNameItem}-selected`);
        previous.classList.remove(`${this.classNameItem}-previous`);
        next.classList.remove(`${this.classNameItem}-next`);
        first.classList.remove(`${this.classNameItem}-first`);
        last.classList.remove(`${this.classNameItem}-last`);

        if (target.className == `${this.controlsClassName}-${this.carouselControls[1]}`) {
        this.carouselArray.forEach((item) => {
            item.classList.remove(`${this.classNameItem}-trigger-previous`)
            item.classList.add(`${this.classNameItem}-trigger-next`)
        })
        switch(upIndex) {
            case this.carouselLength:
            this.carouselArray[0].classList.add(`${this.classNameItem}-last`);
            previous.classList.add(`${this.classNameItem}-first`);
            selected.classList.add(`${this.classNameItem}-previous`);
            next.classList.add(`${this.classNameItem}-selected`);
            last.classList.add(`${this.classNameItem}-next`);
            break
            case 1:
            this.carouselArray[0].classList.add(`${this.classNameItem}-next`);
            this.carouselArray[1].classList.add(`${this.classNameItem}-last`);
            previous.classList.add(`${this.classNameItem}-first`);
            selected.classList.add(`${this.classNameItem}-previous`);
            next.classList.add(`${this.classNameItem}-selected`);
            break
            case 2:
            this.carouselArray[0].classList.add(`${this.classNameItem}-selected`);
            this.carouselArray[1].classList.add(`${this.classNameItem}-next`);
            this.carouselArray[2].classList.add(`${this.classNameItem}-last`);
            previous.classList.add(`${this.classNameItem}-first`);
            selected.classList.add(`${this.classNameItem}-previous`);
            break
            case 3:
            this.carouselArray[0].classList.add(`${this.classNameItem}-previous`);
            this.carouselArray[1].classList.add(`${this.classNameItem}-selected`);
            this.carouselArray[2].classList.add(`${this.classNameItem}-next`);
            this.carouselArray[3].classList.add(`${this.classNameItem}-last`);
            previous.classList.add(`${this.classNameItem}-first`);
            break
            case 4:
            this.setInitialState()
            break
            default: 
            previous.classList.add(`${this.classNameItem}-first`);
            selected.classList.add(`${this.classNameItem}-previous`);
            next.classList.add(`${this.classNameItem}-selected`);
            last.classList.add(`${this.classNameItem}-next`);
            upComming.classList.add(`${this.classNameItem}-last`)
        }
        } 
        
        else {
        this.carouselArray.forEach((item) => {
            item.classList.remove(`${this.classNameItem}-trigger-next`)
            item.classList.add(`${this.classNameItem}-trigger-previous`)
        })
        switch(downIndex) {
            case -1:
            this.carouselArray[(this.carouselLength -1)].classList.add(`${this.classNameItem}-first`);
            first.classList.add(`${this.classNameItem}-previous`);
            previous.classList.add(`${this.classNameItem}-selected`);
            selected.classList.add(`${this.classNameItem}-next`);
            next.classList.add(`${this.classNameItem}-last`);         
            break
            case (this.CarouselLength - 2):
            this.carouselArray[this.carouselLength -1].classList.add(`${this.classNameItem}-previous`);
            this.carouselArray[this.carouselLength -2].classList.add(`${this.classNameItem}-first`);
            previous.classList.add(`${this.classNameItem}-selected`);
            selected.classList.add(`${this.classNameItem}-next`);
            next.classList.add(`${this.classNameItem}-last`);
            break
            case (this.CarouselLength - 3):
            this.carouselArray[this.carouselLength -1].classList.add(`${this.classNameItem}m-selected`);
            this.carouselArray[this.carouselLength -2].classList.add(`${this.classNameItem}-previous`);
            this.carouselArray[this.carouselLength -3].classList.add(`${this.classNameItem}m-first`);
            selected.classList.add(`${this.classNameItem}-next`);
            next.classList.add(`${this.classNameItem}-last`);
            break
        case (this.CarouselLength - 4):
            this.carouselArray[this.carouselLength -1].classList.add(`${this.classNameItem}-next`);
            this.carouselArray[this.carouselLength -2].classList.add(`${this.classNameItem}m-selected`);
            this.carouselArray[this.carouselLength -3].classList.add(`${this.classNameItem}-previous`);
            this.carouselArray[this.carouselLength -4].classList.add(`${this.classNameItem}-first`);
            selected.classList.add(`${this.classNameItem}-next`);
            next.classList.add(`${this.classNameItem}-last`);
            break
            default:
            downComming.classList.add(`${this.classNameItem}-first`)
            first.classList.add(`${this.classNameItem}-previous`);
            previous.classList.add(`${this.classNameItem}-selected`);
            selected.classList.add(`${this.classNameItem}-next`);
            next.classList.add(`${this.classNameItem}-last`);
        }
        }
    }

    useControls() {
        this.controlsContainer.childNodes.forEach(control => {
        control.addEventListener('click', () => {
            const target = control;
            this.setCurrentState(target, this.getCurrentState());
        });
        });
    }
    
    // touch action
    onTouch() {
        let touchstartX = 0;
        let touchendX = 0;
        let clickX = 0;
        let drag = false;
        
        this.carouselContainer.addEventListener('mousedown', function(event) {
        clickX = event.pageX
        drag = true
        }, false)
        
        this.carouselContainer.addEventListener('mouseup', function(event) {
        if(drag) {
            if(event.pageX < clickX) {
                this.setCurrentState( this.controlsContainer.childNodes[1], this.getCurrentState())
            } else if (event.pageX > clickX) {
                this.setCurrentState( this.controlsContainer.childNodes[0], this.getCurrentState())
            }
        }
        }.bind(this), false)
    this.carouselContainer.addEventListener('touchstart', function(event) {
            touchstartX = event.changedTouches[0].screenX;
        }, false);
        this.carouselContainer.addEventListener('touchend', function(event) {
            touchendX = event.changedTouches[0].screenX;
            if (touchendX <= touchstartX) {
                this.setCurrentState( this.controlsContainer.childNodes[1], this.getCurrentState())
            }
            else if (touchendX > touchstartX) {
                this.setCurrentState( this.controlsContainer.childNodes[0], this.getCurrentState())
            }
        }.bind(this), false); 
    }
    }

    const myCarousel = new Carousel({
    container: document.querySelector('.slider'),
    items: document.querySelectorAll('.slider__item'),
    displayControls: true,
    controlsContainer: document.querySelector('.slider__controls'),
    textControls: ["<i class='fas fa-chevron-left'></i>", "<i class='fas fa-chevron-right'></i>"],
    autoplay: true,
    autoplayTime: 3500
    }); 




</script>


</body>
</html>
