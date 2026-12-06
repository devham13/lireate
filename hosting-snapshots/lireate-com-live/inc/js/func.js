///////////////////////////////////////////////////////////////////
//    ПРОСТАЯ ФУНКЦИЯ, ПРИ НАЖАТИИ НА КНОПКУ ПОЯВЛЯЕТСЯ БЛОК, 
//    ПРИ ПОВТОРНОМ НАЖАТИИ ИСЧЕЗАЕТ

function show_box(buttonClass, boxClass, display) {
    let buttons = document.querySelectorAll('.' + buttonClass);
    let box = document.querySelector('#' + boxClass);
    for (let i = 0; i < buttons.length; i++) {
        buttons[i].onclick = function () {
            let displayStyle = box.style.display;
            if (displayStyle == display) {
                box.style.opacity = 0;
                setTimeout(function () {
                    box.style.display = 'none'
                }, 700)
            }
            else {
                box.style.display = display;
                setTimeout(function () {
                    box.style.opacity = 1
                }, 100)
            }
        }
    }
}

// Example: show_box('JS_show_box_button', 'JS_show_box_box', 'flex');


///////////////////////////////////////////////////////////////////
// Example: dropBox('groupIcon', 'naviList');

function dropBox(buttonsClass, boxesClass) {

    let buttons = document.querySelectorAll('.' + buttonsClass);
    let boxes = document.querySelectorAll('.' + boxesClass);

    for (let i = 0; i < buttons.length; i++) {

        buttons[i].onclick = function () {
            for (let n = 0; n < buttons.length; n++) {
                buttons[n].classList.remove(buttonsClass + '-active');
                boxes[n].classList.remove(boxesClass + '-active');
            }
            buttons[i].classList.add(buttonsClass + '-active');
            boxes[i].classList.add(boxesClass + '-active');
        }

    }

}


/* Рабочая функция на 17.04.2021 */
/*
    0. У класса js-drop-down-box (Он предназначен для скрытого элементы) есть пред установленные свойства 
    1. Собираем все элементы с классами js-drop-down-button и js-drop-down-box, их должно быть одинаковое количество
    2. За всеми кнопками закрепляем фукнции

*/
function create_drop_down_boxes() {
    let drop_down_button = document.querySelectorAll('.js-drop-down-button');
    let drop_down_boxes = document.querySelectorAll('.js-drop-down-box');
    function drop_down_open(box) {
        box.style.height = box.scrollHeight + "px";
        box.style.opacity = '1';
    }
    function drop_down_closed(box) {
        box.style.opacity = '0';
        box.style.height = "0px";
    }
    for (let i = 0; i < drop_down_button.length; i++) {
        drop_down_button[i].onclick = function () {
            drop_down_boxes.forEach((box) => {
                drop_down_closed(box)
            })
            let boxHeight = getComputedStyle(drop_down_boxes[i]);
            if (boxHeight.height == drop_down_boxes[i].scrollHeight + "px") {
                drop_down_closed(drop_down_boxes[i])
            }
            else {
                drop_down_open(drop_down_boxes[i]);
            }
        }
    }
    document.addEventListener('click', function (click) {
        if (!click.target.classList.contains('js-drop-down-button')) {
            drop_down_boxes.forEach((box) => {
                drop_down_closed(box)
            })
        }
    });
}
create_drop_down_boxes();