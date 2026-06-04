const groceryList = document.getElementById("groceryList");
const itemPrice  = document.getElementsByClassName("itemPrice")
const itemQuantity = document.getElementsByClassName("itemQuantity")
const itemTotalCost = document.getElementsByClassName("itemTotalCost")
const totalCost = document.getElementById("totalCost")


const changeUpdate = () => {
    console.log('Aantal producten is gewijzigd');
    let totalPrice = 0;
 
    for (let i = 0; i < itemPrice.length; i++) {
        
    const price = parseFloat(itemPrice[i].textContent);
    const quantity = itemQuantity[i].value;
    const subtotal = price * quantity;
   
    itemTotalCost[i].textContent = subtotal.toFixed(2);
    totalPrice += subtotal;
    }
    
    totalCost.textContent = totalPrice.toFixed(2);
}

groceryList.addEventListener("change", changeUpdate);


