const book = {
    title: "The Way of Kings",
    author: "Brandon Sanderson",
    year: 2010,
    rating: 5,
}

console.log(book.title);
console.log(book.author);
console.log(book.year);
console.log(book.rating);

document.getElementById("msg").innerHTML = book.title + " by " + book.author + " (" + book.year + ") - Rating: " + book.rating;