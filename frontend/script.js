try {
  //close menu after tab is selected
  document.querySelectorAll('#profileTabs .nav-link').forEach(link => {
    link.addEventListener('click', () => {
      document.getElementById('burgerMenu').classList.remove('show');
    });
  });
//add click events for the buttons on the different profile tabs 
  var buttons = document.getElementsByClassName('burgerBtn');
  for (var i = 0; i < buttons.length; i++) {
    buttons[i].addEventListener('click', () => {
      document.getElementById('burgerMenu').classList.toggle('show')
    });
  };

} catch {

}

try {
  document.addEventListener('click', (event) => {
    // get what kind of button was clicked 
    const replyBtn = event.target.closest('.replyButton');
    const cancelBtn = event.target.closest('.commentCancel');

    if (replyBtn) {
      // get the comment that the button is a child of and then get its reply box if it has one 
      const commentCard = replyBtn.closest('.commentCard');
      const replyBox = commentCard ? commentCard.querySelector('.replyBox') : null;

      if (replyBox) { //show the reply box if it has one 
        replyBox.classList.toggle('replyHidden');
      }
    }

    if (cancelBtn) {
      // hide the reply box closest to the cancel button that was clicked 
      const replyBox = cancelBtn.closest('.replyBox');
      if (replyBox) {
        replyBox.classList.add('replyHidden');
      }
    }
  });
} catch {
  console.log("no comments");

}


//toggle between login and signup 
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

//code for responsive navbar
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

//code for displaying files after they're uploaded 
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

try {
  //clear the create modal and it's data when it's closed 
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
} catch {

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

    addOptionFilter(value, text) {
      if (this.selectedValues.has(value)) return;

      this.selectedValues.add(value);
      this.createBadge(value, text);
      this.updateCheckbox(value, true);
      this.updateClearButton();
      this.syncHiddenInput(); // Sync hidden input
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

    removeOptionFilter(value) {
      if (!this.selectedValues.has(value)) return;

      this.selectedValues.delete(value);
      this.removeBadge(value);
      this.updateCheckbox(value, false);
      this.updateClearButton();
      this.syncHiddenInput(); // Sync hidden input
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
      return JSON.stringify(Array.from(this.selectedValues));
    }
    getSelectedValuesNames() {
      const selectedElements = Array.from(
        this.container.querySelectorAll('.multiselect-option input[type="checkbox"]:checked')
      );

      const textValues = selectedElements.map(cb => {
        const parent = cb.closest('.multiselect-option');
        const span = parent ? parent.querySelector('span') : null;
        return span ? span.textContent.trim() : parent.getAttribute('data-value');
      });
      console.log(textValues);

      return JSON.stringify(textValues);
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
    setSelectedValuesHidden(values) {
      this.clearAll();
      values.forEach(value => {
        const option = this.dropdown.querySelector(`.multiselect-option[data-value="${value}"]`);
        if (option) {
          const text = option.querySelector('span').textContent;
          this.addOption(value, text);
        }
      });
      this.syncHiddenInput(); // Sync hidden input
    }

    syncHiddenInput() {
      const hiddenInput = document.getElementById('selectedPostFilter');
      if (hiddenInput) {
        hiddenInput.value = this.getSelectedValues();
      }
    }
  }

  // Initialize the multiselects
  let multiselectInstances = [];
  // different multiselects 
  let msCreatePost = null;
  let msFlagPost = null;
  let msPostFilter = null;
  let msArchiveFilter = null;

  document.addEventListener('DOMContentLoaded', function () {
    try {
      const multiselectContainers = document.querySelectorAll('.multiselect-container');

      // Instantiate all multiselects 
      const multiselectInstances = Array.from(multiselectContainers).map(
        container => new MultiSelect(container)
      );

      //get the containers that hold the multiselects 
      const msModalContainer = document.getElementById('modalMultiSelect');
      const msFlagContainer = document.getElementById('flagMultiSelect');
      const msPostsContainer = document.getElementById('postMS');
      const msArchiveContainer = document.getElementById('archiveMS');

      //find the correct multiselect based on the container 
      msCreatePost = multiselectInstances.find(ms => {
        return ms.container === msModalContainer || msModalContainer?.contains(ms.container);
      });

      msFlagPost = multiselectInstances.find(ms => {
        return ms.container === msFlagContainer || msFlagContainer?.contains(ms.container);
      });

      msPostFilter = multiselectInstances.find(ms => {
        return ms.container === msPostsContainer || msPostsContainer?.contains(ms.container);
      });

      if (msPostFilter && window.persistedPostFilterValues && window.persistedPostFilterValues.length > 0) {
        msPostFilter.setSelectedValues(window.persistedPostFilterValues);
      }

      msArchiveFilter = multiselectInstances.find(ms => {
        return ms.container === msArchiveContainer || msArchiveContainer?.contains(ms.container);
      });

      //add event listeners for when the forms that the multiselcts are attached to are submitted. When they're submitted set the hidden fields that are a part of the form's values to the values of the multiselects. This is for the php  
      const createForm = document.querySelector('#createModal form');
      if (createForm) {
        createForm.addEventListener('submit', () => {
          const hiddenInput = document.getElementById('selectedValuesInput');
          if (hiddenInput && msCreatePost) {
            hiddenInput.value = msCreatePost.getSelectedValues();
          }
        });
      }

      const postFilter = document.getElementById('postFilter');
      if (postFilter) {
        postFilter.addEventListener('submit', () => {
          const hiddenInput = document.getElementById('selectedPostFilter');
          if (hiddenInput && msPostFilter) {
            hiddenInput.value = msPostFilter.getSelectedValues();
          }
        });
      }

      const archiveFilter = document.getElementById('archiveFilter');
      if (archiveFilter) {
        archiveFilter.addEventListener('submit', () => {
          const hiddenInput = document.getElementById('selectedArchiveFilter');
          if (hiddenInput && msArchiveContainer) {
            hiddenInput.value = msPostFilter.getSelectedValues();
          }
        });
      }

      const flagForm = document.querySelector('#flagModal form') || document.getElementById('flagForm');
      if (flagForm) {
        flagForm.addEventListener('submit', () => {
          const hiddenInput = document.getElementById('selectedValuesFlag');
          if (hiddenInput && msFlagPost) {
            hiddenInput.value = msFlagPost.getSelectedValuesNames();
          }
        });
      }

    } catch (error) {
      console.error("Multiselect initialization error:", error);
    }
  });
} catch {
  console.log("No");

}


try {
  document.addEventListener('change', function (e) {
    const checkbox = e.target;
    if (!checkbox) return;

    // Check if target is a post button or comment button
    const isPostAction = checkbox.classList.contains('IconButtons');
    const isCommentAction = checkbox.classList.contains('IconButtonsComment');

    if (!isPostAction && !isCommentAction) return;

    const targetId = checkbox.getAttribute('data-id');
    const targetType = checkbox.getAttribute('data-type');
    const isChecked = checkbox.checked;

    // Select the appropriate text element for updating count
    const countElem = isPostAction
      ? document.getElementById('likeTotal')
      : checkbox.parentElement.querySelector('.commentLike');

    let currentCount = countElem ? (parseInt(countElem.textContent, 10) || 0) : 0;

    fetch('../backend/likeHandler.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({
        id: targetId,
        type: targetType,
        action: isChecked ? 'like' : 'unlike'
      })
    })
      .then(response => response.json())
      .then(data => {
        if (data.success) {
          if (countElem && (targetType === 'vote' || targetType === 'comment' || targetType === 'subComment')) {
            countElem.textContent = isChecked ? currentCount + 1 : Math.max(0, currentCount - 1);
          }
        } else {
          checkbox.checked = !isChecked; // Revert checkbox state
          alert(data.message || 'Error updating state.');
        }
      })
      .catch(err => {
        checkbox.checked = !isChecked; // Revert on network failure
        console.error('AJAX Error:', err);
      });
  });
} catch {

}

