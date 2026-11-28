import mongoose from "mongoose";

const productSchema = new mongoose.Schema({
  name: { type: String, required: true },

  category: {
    type: String,
    enum: ["Khadar", "Lelan", "Dhank"],
    required: true
  },

  description: String,
  price: Number,
  currency: { type: String, default: "PKR" },

  sku: String,
  fabric: String,

  sizes: [String],
  colors: [String],

  availability: String,

  image_urls: [String],
  product_url: {
    type: String,
    unique: true
  },

  rating: Number,
  review_count: Number,

  scraped_at: {
    type: Date,
    default: Date.now
  }
});

export default mongoose.model(
  "JTProduct",
  productSchema
);
