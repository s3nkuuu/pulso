function selectCard(card) {
    // Get the radio input element associated with the clicked card
    const radioInput = card.querySelector('input[type="radio"]');

    // Get the position, name, and partylist of the candidate
    const position = card.getAttribute('data-position');
    const candidateImage = card.querySelector('img').src;
    const candidateName = card.querySelector('.card-title').textContent;
    const partylist = card.querySelector('.card-body p').textContent.replace('Partylist: ', '').trim();

    // Get the current college (if present) from the parent row
    const college = card.closest('.college-group') ? card.closest('.college-group').querySelector('h4').innerText : '';

    // If the position is Student Regent or Deputy Student Regent (1 vote across all colleges)
    if (position === 'student regent' || position === 'deputy student regent') {
        // Get all cards for the current position
        const cards = document.querySelectorAll('.card[data-position="' + position + '"]');

        // Deselect all other cards for this position
        cards.forEach(function (otherCard) {
            otherCard.classList.remove('selected');
            otherCard.querySelector('input[type="radio"]').checked = false;
        });

        // If the card was clicked and it is not already selected, check the radio button and highlight the card
        if (!card.classList.contains('selected')) {
            // Set the radio button to checked
            radioInput.checked = true;

            // Add the highlight class to the clicked card
            card.classList.add('selected');
        } else {
            // If clicked again, remove the highlight and uncheck the radio button
            radioInput.checked = false;
            card.classList.remove('selected');
        }

        // Update the left side panel with the selected candidate for Student Regent/Deputy Regent
        updateSelectedCandidates(position, candidateName, college, candidateImage, true);
    } else {
        // For Councilor, Representative, and other positions (1 vote per college)
        const cards = document.querySelectorAll('.card[data-position="' + position + '"]');

        // Deselect all other cards for this position and college
        cards.forEach(function (otherCard) {
            if (otherCard !== card && otherCard.closest('.college-group').querySelector('h4').innerText === college) {
                otherCard.classList.remove('selected');
                otherCard.querySelector('input[type="radio"]').checked = false;
            }
        });

        // If the card was clicked and it is not already selected, check the radio button and highlight the card
        if (!card.classList.contains('selected')) {
            // Set the radio button to checked
            radioInput.checked = true;

            // Add the highlight class to the clicked card
            card.classList.add('selected');
        } else {
            // If clicked again, remove the highlight and uncheck the radio button
            radioInput.checked = false;
            card.classList.remove('selected');
        }

        // Update the left side panel with the selected candidate for Councilor/Representative
        updateSelectedCandidates(position, candidateName, college, candidateImage, false);
    }
}

function updateSelectedCandidates(position, candidateName, college, candidateImage) {
    let listElement;

    // Determine which list to update based on the position
    if (position === 'student regent') {
        listElement = document.getElementById('student-regent-list');
        // Clear the list for Student Regent to only show the current selection
        listElement.innerHTML = '';
        const listItem = createListItem(candidateName, college, candidateImage);
        listElement.appendChild(listItem);
    } else if (position === 'deputy student regent') {
        listElement = document.getElementById('deputy-student-regent-list');
        // Clear the list for Deputy Student Regent to only show the current selection
        listElement.innerHTML = '';
        const listItem = createListItem(candidateName, college, candidateImage);
        listElement.appendChild(listItem);
    } else if (position === 'councilor' || position === 'representative') {
        listElement = position === 'councilor' ? document.getElementById('councilor-list') : document.getElementById('representative-list');
        // For Councilor and Representative, keep adding candidates without removing previous ones
        const listItem = createListItem(candidateName, college, candidateImage);
        listElement.appendChild(listItem);
    }
}

// Helper function to create list item
function createListItem(candidateName, college, candidateImage) {
    const listItem = document.createElement('li');
    listItem.innerHTML = `
<span class="candidate-name">${candidateName}</span>
<span class="candidate-college">${college}</span>
`;
    return listItem;
}