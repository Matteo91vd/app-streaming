import mongoose from "mongoose";
import bcrypt from "bcrypt";

const userSchema = new mongoose.Schema({
    nome:{
        type: String,
        required: true,
        trim: true
    },
    cognome:{
        type: String,
        required: true,
        trim: true
    },
    email:{
        type: String,
        required: true,
        trim: true,
        unique: true,
        lowercase: true,
        validate: {
            validator: function(email) {
                return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
            },
        message: "Email non valida"
        }
    },
    password:{
        type: String,
        required: true,
        minlength: [8, "La password deve contenere almeno 8 caratteri"]
    },
    privacy:{
        type: Boolean,
        required: true
        
    }
}, { timestamps: true
});

// middleware per criptare la password prima del salvataggio su db
userSchema.pre("save", async function(next) {
    // Se password non è cambiata, salta l'hashing
    if (!this.isModified("password")) return next();
    
    const salt = await bcrypt.genSalt(11);

    this.password = await bcrypt.hash(this.password, salt); // hash della password
    
    next(); // passa continua con il salvataggio"
});


export default mongoose.model("Utenti", userSchema, "utenti");