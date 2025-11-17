// Photo data for this specific event
const photos = [
  {
    id: 1,
    imageUrl: "images/iit_ropar/1.jpeg",
  },
  {
    id: 2,
    imageUrl: "images/iit_ropar/2.jpeg",
  },
  {
    id: 3,
    imageUrl: "images/iit_ropar/3.jpeg",
  },
  {
    id: 4,
    imageUrl: "images/iit_ropar/4.jpeg",
  },
  {
    id: 5,
    imageUrl: "images/iit_ropar/5.jpeg",
  },
  {
    id: 6,
    imageUrl: "images/iit_ropar/6.jpeg",
  },
  {
    id: 7,
    imageUrl: "images/iit_ropar/7.jpeg",
  },
  {
    id: 8,
    imageUrl: "images/iit_ropar/8.jpeg",
  },
  {
    id: 9,
    imageUrl: "images/iit_ropar/9.jpeg",
  },
  {
    id: 10,
    imageUrl: "images/iit_ropar/10.jpeg",
  },
  {
    id: 11,
    imageUrl: "images/iit_ropar/11.jpeg",
  },
  {
    id: 12,
    imageUrl: "images/iit_ropar/12.jpeg",
  },
  {
    id: 13,
    imageUrl: "images/iit_ropar/13.jpeg",
  },
];

// DOM elements
const photoGrid = document.getElementById("photoGrid");

// Initialize the gallery
function initGallery() {
  renderPhotos();
}

// Render photos to the grid
function renderPhotos() {
  photoGrid.innerHTML = "";

  photos.forEach((photo) => {
    const gridItem = document.createElement("div");
    gridItem.className = "grid-item";

    gridItem.innerHTML = `
            <img src="${photo.imageUrl}" alt="Bug2Build Workshop Photo" loading="lazy">
          `;

    photoGrid.appendChild(gridItem);
  });

  // Initialize Masonry layout after images are loaded
  imagesLoaded(photoGrid, function () {
    new Masonry(photoGrid, {
      itemSelector: ".grid-item",
      columnWidth: ".grid-item",
      percentPosition: true,
      gutter: 20,
    });
  });
}

// Initialize the gallery when DOM is loaded
document.addEventListener("DOMContentLoaded", initGallery);
