-- 1. Création de la table Organisation
CREATE TABLE organisations (
    id_organisation SERIAL PRIMARY KEY,
    sigle_organisation VARCHAR(255) NOT NULL,
    nom_organisation VARCHAR(255) NOT NULL,
    categorie_organisation VARCHAR(255) NOT NULL,
    secteuractivite_organisation VARCHAR(255) NOT NULL,
);
-- 2. Création de la table Users avec clé étrangère vers Organisation
CREATE TABLE users (
    id_user SERIAL PRIMARY KEY,
    email_user VARCHAR(255) UNIQUE NOT NULL,
    password_user VARCHAR(255) NOT NULL,
    fullname_user VARCHAR(255) NOT NULL,
    phonenumber_user VARCHAR(20),
    role_user VARCHAR(100),
    user_is_active BOOLEAN DEFAULT TRUE,
    createdate_user TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    user_changed_password VARCHAR(255),
    passwordchange_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    user_created_by VARCHAR(255),
    nbre_tentative_connection INT NOT NULL,
    -- Clé étrangère
    organisation_id INT NOT NULL,
    CONSTRAINT fk_organisation FOREIGN KEY (organisation_id) REFERENCES organisations (id_organisation) ON DELETE CASCADE -- Si on supprime l'organisation, on supprime aussi ses users
    ON UPDATE CASCADE
);