// Photo data for this specific event
const photos = [
  {
    id: 1,
    imageUrl: "images/awareness_majatri/1.jpg",
  },
  {
    id: 2,
    imageUrl: "images/awareness_majatri/2.jpg",
  },
  {
    id: 3,
    imageUrl: "images/awareness_majatri/3.jpg",
  },
  {
    id: 4,
    imageUrl: "images/awareness_majatri/4.jpg",
  },
  {
    id: 5,
    imageUrl: "images/awareness_majatri/5.jpg",
  },
  {
    id: 6,
    imageUrl: "images/awareness_majatri/6.jpg",
  },
  {
    id: 7,
    imageUrl: "images/awareness_majatri/7.jpg",
  },
  {
    id: 8,
    imageUrl: "images/awareness_majatri/8.jpg",
  },
  {
    id: 9,
    imageUrl: "images/awareness_majatri/9.jpg",
  },
  {
    id: 10,
    imageUrl: "images/awareness_majatri/10.jpg",
  },
  {
    id: 11,
    imageUrl: "images/awareness_majatri/11.jpg",
  },
  {
    id: 12,
    imageUrl: "images/awareness_majatri/12.jpg",
  },
  {
    id: 13,
    imageUrl: "images/awareness_majatri/13.jpg",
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
