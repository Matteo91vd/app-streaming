import mongoose from "mongoose";

const filmSchema = new mongoose.Schema({
    title: String,
    type: String, 
    genre: Array,
    year: Number,
    director: String,
    description: String,
    posterImage: String,
    backdropImage: String,
    rating: Number,
    duration: String,
    price: Number,
    isPremium: Boolean,
    isFree: Boolean,
    trailerUrl: String,
    categories: Array,
    slug: { type: String, unique: true }
});

export default mongoose.model("Film", filmSchema, "film"); 
// "Film" nome schema mongoose, "film" nome corrispondente alla collezione salvata su mongodb