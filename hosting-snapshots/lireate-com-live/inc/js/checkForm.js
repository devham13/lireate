/*
	
*/
let inputBox = document.querySelectorAll('.input-box');
let prompts = {
	name: {
		required:'Укажите Ваше имя',
		wrong: 'Укажите Ваше имя правильно: Алексей'},
	tel: {
		required:'Укажите номер телефона',
		wrong: 'Укажите номер телефона в правильном формате +7(933)322-63-71'},
	email: {
		required:'Укажите почтовый адрес',
		wrong: 'Укажите корректный адрес почты example@mail.ru'
	}
}

// Функция для определения положения label в зависимости от фокусировки на инпуте
function changeLabel(label, add_or_remove){
	(add_or_remove == 'add') ? label.classList.add("label_not_active") : label.classList.remove("label_not_active")}

// Фунция проверяет обязательное ли поле и если обязательное, то выводит сообщение
function checkRequered(input, inputPromt){
	if(input.value != ''){return}
	let prompt = input.type;
	if(prompt == 'text') {prompt = input.getAttribute('prompt')}}

function checkValidity(input, inputPromt){
	let prompt = input.type;
	if (prompt == 'text') {prompt = input.getAttribute('prompt')}
	
	if (!input.value){
		if(input.required){
			inputPromt.textContent = prompts[prompt]['required']
			input.classList.add("inputError");}
		else{
			input.classList.remove("inputError");
			inputPromt.textContent = ''
			return}}
	
	if(input.value){
		console.log('1')
		if(!input.checkValidity()){
			 inputPromt.textContent = prompts[prompt]['wrong']
			 input.classList.add("inputError");
			 }
		else{
			input.classList.remove("inputError");
			inputPromt.textContent = ''
			return}}
}

// Функция которая добавляется ко всем полям формы и проверяет их при 3 действия: 
// когда она активная, неактивна и производится дейтсвие 
let checkInput = function(inputOne, label, inputPromt){
 
    // 1. Поле становится активным
    inputOne.onfocus = function(){
        // Указатель (label) меняет стилистику
				changeLabel(label, 'add');
        // Если это поле для телефонного номера, вставляем сразу +7 (
        if(inputOne.type == 'tel' && !inputOne.value){ inputOne.value = "+7 (";}}       

    // 2. Фукция когда поле перестаёт быть активным
    inputOne.onblur = function(){
      // Если это поле для номера телефона и ничего не ввели, но убери +7 (
      if(inputOne.type == 'tel' && inputOne.value.length <= 4 ){ 
					inputOne.value = "";}
			//Если поле пустое вернуть надо label
			if(!inputOne.value){changeLabel(label, 'remove')}
			//Проверяем валидацию
			checkValidity(inputOne, inputPromt)}
    
    // 3. Значение поля как то изменено
    inputOne.oninput = () => {
        // Если у поля есть класс mask_true добавляем в полю маску, в основном для номера телефона
        if(inputOne.classList.contains('mask_true')){ checking_mask(inputOne);  }
        // Запрет на пробелы в начале строки
        if(inputOne.value.charAt === ' ') { inputOne.value = ''; }
        // При каждом изменении проверяем, соответсвует ли значение шаблону и меняем стилистику
        if(inputOne.checkValidity()){
			inputOne.classList.remove("inputError")
			inputPromt.textContent = ''}
		}
}

for(var i = 0; i < inputBox.length; i++){ 
    var inputOne = inputBox[i].querySelector('input');
    var labels = inputBox[i].querySelector('.label');
    var inputPromt = inputBox[i].querySelector('.prompt');
    checkInput(inputOne, labels, inputPromt);}

// функция для проверки по маске
function checking_mask(inputOne){
    // Получаем начальную позицию мыши
    let selectPosition = inputOne.selectionStart;
    if(inputOne.selectionStart < 4){selectPosition += 4}      
  
    // Получаем значение введённое в поле и удаляем всё лишнее
    let value = inputOne.value.replace(/[^\d]/g, ''); // Удаляем всё кроме цифр
    value = value.substr(1, value.length) // Удаляем 7 в начале строки
    if (value.length > 11){value = value.substr(0, 11)} // Укорачиваем

    // Создаём новое значение которое будет присвоено input
    let newValue ='+7 (';
    
    // Запускаем цикл, равный количуству элементов в placeholder
    let placeholder = inputOne.getAttribute('placeholder');
    for(let i = 4, j = 0; i < placeholder.length; i++, j++){
        
      //Если в значении не осталось элементов прекращаем цикл
      if(!value[j]){break}
      
      // Проверяем четвёртый элемент в placeholder
      if(placeholder[i] == 'X'){ 
        newValue += value[j]}
      else{
        while(placeholder[i] != 'X'){

          if(inputOne.selectionStart-1 == i){selectPosition = inputOne.selectionStart + (inputOne.selectionStart - i) +1}
          newValue += placeholder[i];
          i++;
          if(placeholder[i] == 'X'){ newValue += value[j]}
        }
        
      }
      
    }
  inputOne.value = newValue;
  inputOne.selectionStart = selectPosition;
  inputOne.selectionEnd = selectPosition;  
}



