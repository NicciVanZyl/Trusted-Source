//close menu after tab is selected
try {
  document.querySelectorAll('#profileTabs .nav-link').forEach(link => {
  link.addEventListener('click', () => {
    document.getElementById('burgerMenu').classList.remove('show');
  });
});

var buttons = document.getElementsByClassName('burgerBtn');
for (var i = 0; i < buttons.length; i++) {
  buttons[i].addEventListener('click', () => {
    document.getElementById('burgerMenu').classList.toggle('show')
  });
};

} catch {
  
}

try {
  let openReplyButtons = document.querySelectorAll('.replyButton');
  let commentBoxes = document.querySelectorAll('.replyBox');
  let commentCancels = document.querySelectorAll('.commentCancel');

  for (let i = 0; i < openReplyButtons.length; i++) {
    openReplyButtons[i].addEventListener('click', () => {
      commentBoxes[i].classList.toggle('replyHidden');
    })
    commentCancels[i].addEventListener('click', () => {
      commentBoxes[i].classList.add('replyHidden');
    })
  }
} catch {
  console.log("no comments");

}



try {
  let loginBackgrounds = document.querySelectorAll(".loginContainer");
  let toggleSignup = document.getElementById('swapToSignup');
  let toggleLogin = document.getElementById('swapToLogin');

  toggleSignup.addEventListener('click', (e) => {
    e.preventDefault();
    loginBackgrounds[0].classList.remove("loginShow");
    loginBackgrounds[1].classList.add("loginShow");
  })
  toggleLogin.addEventListener('click', (e) => {
    e.preventDefault();
    loginBackgrounds[1].classList.remove("loginShow");
    loginBackgrounds[0].classList.add("loginShow");
  })
} catch {
  console.log("it broken");

}

//slider adapted JQuery code
try {
  $(document).ready(function () {
    // get card width dynamically
    cardWidth = $(".slide-card").width();
    // next-arrow
    $('#next-arrow').click(function () {
      var firstChildAppend = $(".slide-card:first-child()");
      $(".slide-card").animate({ left: -cardWidth }, function () {
        $('.slider-wrap').append(firstChildAppend);
        $(".slide-card").css({
          left: 0,
        })
      })
    });
    // previous-arrow
    $('#previous-arrow').click(function () {
      var lastChildPrepend = $(".slide-card:last-child()");
      $(".slide-card").animate({ left: cardWidth }, function () {
        $('.slider-wrap').prepend(lastChildPrepend);
        $(".slide-card").css({
          left: 0,
        })
      })
    });
  });
} catch {
  console.log("it broken");
}

try {
  document.addEventListener('DOMContentLoaded', () => {
    const navToggle = document.getElementById('navToggle');
    const navLinks = document.getElementById('navLinks');
    try {
      navToggle.addEventListener('click', () => {
        navLinks.classList.toggle('mobile-active');
      });
    } catch (error) {

    }

  });
} catch {
  console.log("it broken");
}

try {

  document.getElementById('filesToUpload').addEventListener('change', function (event) {
    const container = document.getElementById('previewContainer');
    container.innerHTML = ''; // Clear previous previews

    const files = event.target.files;
    const allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'mp4', 'mov'];

    // Loop through each selected file
    Array.from(files).forEach(file => {
      const extension = file.name.split('.').pop().toLowerCase();

      // Validate file extension
      if (!allowedExtensions.includes(extension)) {
        return; // Skip invalid files
      }

      // Create a local object URL for the file
      const fileURL = URL.createObjectURL(file);

      // Handle video preview
      if (extension === 'mp4' || extension === 'mov') {
        const video = document.createElement('video');
        video.src = fileURL;
        video.controls = true;
        video.style.maxWidth = '200px';
        video.classList.add('col', 'mb-2', 'previews')
        container.appendChild(video);
      }
      // Handle image preview
      else {
        const img = document.createElement('img');
        img.src = fileURL;
        img.classList.add('col', 'mb-2', 'previews')
        img.style.maxWidth = '200px';
        container.appendChild(img);
      }
    });
  });
} catch {

}

function clearCreateModal() {
  let msCreatePost;

  const modal = document.getElementById('createModal');
  modal.addEventListener('hidden.bs.modal', function () {
    const form = modal.querySelector('form');
    if (form) form.reset();

    // Clear image/video previews
    const previewContainer = document.getElementById('previewContainer');
    if (previewContainer) previewContainer.innerHTML = '';

    // Clear multiselect badges
    if (msCreatePost) {
      msCreatePost.clearAll();
    };
  });
}

try {
  // Initialize the multiselect and keep a reference to it
  clearCreateModal();

  // code gotten from xstats on codepen and adapted 

  class MultiSelect {
    constructor(container) {
      this.container = container;
      this.inputWrapper = container.querySelector('.multiselect-input-wrapper');
      this.searchInput = container.querySelector('.multiselect-search');
      this.dropdown = container.querySelector('.multiselect-dropdown');
      this.badgesContainer = container.querySelector('.multiselect-badges');
      this.clearButton = container.querySelector('.multiselect-clear');
      this.options = container.querySelectorAll('.multiselect-option');
      this.noResults = container.querySelector('.multiselect-no-results');

      this.selectedValues = new Set();
      this.isDropdownOpen = false;

      this.init();
    }

    init() {
      this.bindEvents();
    }

    bindEvents() {
      // Input wrapper click - focus search input and show dropdown
      this.inputWrapper.addEventListener('click', (e) => {
        if (e.target === this.inputWrapper || e.target === this.badgesContainer) {
          this.searchInput.focus();
          this.showDropdown();
        }
      });

      // Search input events
      this.searchInput.addEventListener('focus', () => this.showDropdown());
      this.searchInput.addEventListener('input', (e) => this.filterOptions(e.target.value));
      this.searchInput.addEventListener('keydown', (e) => this.handleKeydown(e));

      // Option selection
      this.options.forEach(option => {
        option.addEventListener('click', (e) => {
          e.preventDefault();
          const checkbox = option.querySelector('input[type="checkbox"]');
          const value = option.getAttribute('data-value');
          const text = option.querySelector('span').textContent;

          if (this.selectedValues.has(value)) {
            this.removeOption(value);
          } else {
            this.addOption(value, text);
          }
        });
      });

      // Clear all button
      this.clearButton.addEventListener('click', () => this.clearAll());

      // Click outside to close dropdown
      document.addEventListener('click', (e) => {
        if (!this.container.contains(e.target)) {
          this.hideDropdown();
        }
      });
    }

    handleKeydown(e) {
      if (e.key === 'Backspace' && this.searchInput.value === '' && this.selectedValues.size > 0) {
        // Remove last selected option
        const lastValue = Array.from(this.selectedValues).pop();
        this.removeOption(lastValue);
      } else if (e.key === 'Escape') {
        this.hideDropdown();
        this.searchInput.blur();
      }
    }

    addOption(value, text) {
      if (this.selectedValues.has(value)) return;

      this.selectedValues.add(value);
      this.createBadge(value, text);
      this.updateCheckbox(value, true);
      this.updateClearButton();
      this.searchInput.value = '';
      this.filterOptions('');
      this.searchInput.focus();

    }

    removeOption(value) {
      if (!this.selectedValues.has(value)) return;

      this.selectedValues.delete(value);
      this.removeBadge(value);
      this.updateCheckbox(value, false);
      this.updateClearButton();
    }

    createBadge(value, text) {
      const badge = document.createElement('div');
      badge.className = 'multiselect-badge';
      badge.setAttribute('data-value', value);
      badge.innerHTML = `
            <span>${text}</span>
            <button type="button" class="multiselect-badge-remove" data-value="${value}"><i class="fa-solid fa-xmark"></i></button>
        `;

      // Add remove event listener
      badge.querySelector('.multiselect-badge-remove').addEventListener('click', (e) => {
        e.stopPropagation();
        this.removeOption(value);
      });

      this.badgesContainer.appendChild(badge);

    }

    removeBadge(value) {
      const badge = this.badgesContainer.querySelector(`.multiselect-badge[data-value="${value}"]`);
      if (badge) {
        badge.remove();
      }
    }

    updateCheckbox(value, checked) {
      const option = this.dropdown.querySelector(`.multiselect-option[data-value="${value}"]`);
      if (option) {
        const checkbox = option.querySelector('input[type="checkbox"]');
        checkbox.checked = checked;
      }
    }

    updateClearButton() {
      if (this.selectedValues.size > 0) {
        this.clearButton.style.display = 'block';
      } else {
        this.clearButton.style.display = 'none';
      }
    }

    clearAll() {
      const values = Array.from(this.selectedValues);
      values.forEach(value => this.removeOption(value));
      this.searchInput.focus();
    }

    filterOptions(searchTerm) {
      const term = searchTerm.toLowerCase();
      let hasVisibleOptions = false;

      this.options.forEach(option => {
        const text = option.querySelector('span').textContent.toLowerCase();
        const isVisible = text.includes(term);

        if (isVisible) {
          option.classList.remove('d-none');
          hasVisibleOptions = true;
        } else {
          option.classList.add('d-none');
        }
      });

      // Show/hide no results message
      if (hasVisibleOptions) {
        this.noResults.style.display = 'none';
      } else {
        this.noResults.style.display = 'block';
      }
    }

    showDropdown() {
      this.dropdown.classList.add('show');
      this.isDropdownOpen = true;
    }

    hideDropdown() {
      this.dropdown.classList.remove('show');
      this.isDropdownOpen = false;
    }

    // Public method to get selected values
    getSelectedValues() {
      document.getElementById('selectedValuesInput').value = JSON.stringify(Array.from(this.selectedValues));
    }

    // Public method to set selected values
    setSelectedValues(values) {
      this.clearAll();
      values.forEach(value => {
        const option = this.dropdown.querySelector(`.multiselect-option[data-value="${value}"]`);
        if (option) {
          const text = option.querySelector('span').textContent;
          this.addOption(value, text);
        }
      });
    }
  }

  // Initialize the multiselect
  let multiselectInstances = [];

  document.addEventListener('DOMContentLoaded', function () {
    const multiselectContainers = document.querySelectorAll('.multiselect-container');
    multiselectInstances = Array.from(multiselectContainers).map(
      container => new MultiSelect(container)
    );
    let msContainer = document.getElementById('#modalMultiSelect');
    msCreatePost = multiselectInstances.find(ms => {
      return ms.parentElement == msContainer;
    })
  });
  document.querySelector('#createModal form').addEventListener('submit', (e) => {
    msCreatePost.getSelectedValues();
  });
} catch {

}