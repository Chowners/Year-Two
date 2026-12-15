
const messages = [
    "You will be attacked by a grue.",
    "A journey of a thousand miles begins with a broken fan belt and a flat tire.",
    "The only way to get rid of a temptation is to yield to it.",
    "There is no place like 127.0.0.1.",
    "Never trust a computer you can't throw out a window.",
    "A fool and his money are soon partying.",
    "The generation of random numbers is too important to be left to chance.",
    "You are not expected to understand this.",
    "Computers are useless. They can only give you answers.",
    "In case of fire, git commit, git push, and git out of there.",
    "The road to hell is paved with good intentions and bad documentation.",
    "If at first you don't succeed, redefine success.",
    "A computer lets you make more mistakes faster than any invention in human history, with the possible exceptions of handguns and tequila.",
    "The best way to accelerate a computer running Windows is at 9.8 m/s².",
    "There are 10 types of people in this world: those who understand binary and those who don't.",
    "You can't have everything. Where would you put it?",
    "Some people have a way with words, and other people... oh, not have way.",
    "The secret of success is sincerity. Once you can fake that, you've got it made.",
    "If you think nobody cares whether you're alive, try missing a couple of payments.",
    "A little inaccuracy sometimes saves tons of explanation.",
    "The universe is full of magical things patiently waiting for our wits to grow sharper.",
    "Unix is user-friendly. It's just very selective about who its friends are.",
    "You will be reincarnated as a potato.",
    "The trouble with doing something right the first time is that nobody appreciates how difficult it was.",
    "To err is human, but to really foul things up requires a computer.",
    "Everything should be made as simple as possible, but not simpler.",
    "You can do anything, but not everything.",
    "The first rule of intelligent tinkering is to save all the parts.",
    "When all else fails, read the manual.",
    "Fortune favours the bold, but fortune cookies favour everyone."
];

const doors = document.querySelectorAll(".door");
const messageBox = document.querySelector("#messageBox");

doors.forEach(function (door) {
    door.addEventListener("click", function() {
        const day = Number(door.id.replace("door", ""));
        messageBox.textContent = messages[day - 1];
        door.classList.add("open");
    });
});
