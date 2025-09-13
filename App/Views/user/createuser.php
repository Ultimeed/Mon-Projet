<div class="dashboard-body">
                <!-- Formulaire Patient -->
                <div class="form-section active" id="patient-form">
                    <div class="form-group">
                        <label for="patient-nom">Nom</label>
                        <input type="text" id="patient-nom" required>
                    </div>
                    <div class="form-group">
                        <label for="patient-prenom">Prénom</label>
                        <input type="text" id="patient-prenom" required>
                    </div>
                    <div class="form-group">
                        <label for="patient-email">Email</label>
                        <input type="email" id="patient-email" required>
                    </div>
                    <div class="form-group">
                        <label for="patient-tel">Téléphone</label>
                        <input type="tel" id="patient-tel">
                    </div>
                    <div class="form-group">
                        <label for="patient-ddn">Date de naissance</label>
                        <input type="date" id="patient-ddn" required>
                    </div>
                    <div class="form-group">
                        <label for="patient-genre">Genre</label>
                        <select id="patient-genre" required>
                            <option value="">Sélectionner</option>
                            <option value="M">Masculin</option>
                            <option value="F">Féminin</option>
                            <option value="A">Autre</option>
                        </select>
                    </div>
                    <div class="form-group full-width">
                        <label for="patient-adresse">Adresse</label>
                        <textarea id="patient-adresse" rows="2"></textarea>
                    </div>
                    <div class="form-group">
                        <label for="patient-numsecu">Numéro de sécurité sociale</label>
                        <input type="text" id="patient-numsecu">
                    </div>
                    <div class="form-group">
                        <label for="patient-assurance">Assurance maladie</label>
                        <input type="text" id="patient-assurance">
                    </div>
                    <div class="form-group full-width">
                        <div class="checkbox-group">
                            <input type="checkbox" id="patient-notify">
                            <label for="patient-notify">Envoyer un email de bienvenue avec les informations de connexion</label>
                        </div>
                    </div>
                    <div class="form-group full-width">
                        <button class="btn-patient"><i class="fas fa-user-plus"></i> Enregistrer le patient</button>
                    </div>
                </div>

                <!-- Formulaire Médecin -->
                <div class="form-section" id="medecin-form">
                    <div class="form-group">
                        <label for="medecin-nom">Nom</label>
                        <input type="text" id="medecin-nom" required>
                    </div>
                    <div class="form-group">
                        <label for="medecin-prenom">Prénom</label>
                        <input type="text" id="medecin-prenom" required>
                    </div>
                    <div class="form-group">
                        <label for="medecin-email">Email professionnel</label>
                        <input type="email" id="medecin-email" required>
                    </div>
                    <div class="form-group">
                        <label for="medecin-tel">Téléphone</label>
                        <input type="tel" id="medecin-tel">
                    </div>
                    <div class="form-group">
                        <label for="medecin-specialite">Spécialité</label>
                        <select id="medecin-specialite" required>
                            <option value="">Sélectionner une spécialité</option>
                            <option value="generaliste">Médecine générale</option>
                            <option value="cardiologie">Cardiologie</option>
                            <option value="dermatologie">Dermatologie</option>
                            <option value="pediatrie">Pédiatrie</option>
                            <option value="psychiatrie">Psychiatrie</option>
                            <option value="autre">Autre</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="medecin-numordre">Numéro d'ordre</label>
                        <input type="text" id="medecin-numordre" required>
                    </div>
                    <div class="form-group full-width">
                        <label for="medecin-diplomes">Diplômes et formations</label>
                        <textarea id="medecin-diplomes" rows="2"></textarea>
                    </div>
                    <div class="form-group full-width">
                        <label for="medecin-experience">Expérience professionnelle</label>
                        <textarea id="medecin-experience" rows="2"></textarea>
                    </div>
                    <div class="form-group full-width">
                        <div class="checkbox-group">
                            <input type="checkbox" id="medecin-notify">
                            <label for="medecin-notify">Envoyer un email de bienvenue avec les informations de connexion</label>
                        </div>
                    </div>
                    <div class="form-group full-width">
                        <button class="btn-medecin"><i class="fas fa-user-md"></i> Enregistrer le médecin</button>
                    </div>
                </div>

                <!-- Formulaire Administrateur -->
                <div class="form-section" id="admin-form">
                    <div class="form-group">
                        <label for="admin-nom">Nom</label>
                        <input type="text" id="admin-nom" required>
                    </div>
                    <div class="form-group">
                        <label for="admin-prenom">Prénom</label>
                        <input type="text" id="admin-prenom" required>
                    </div>
                    <div class="form-group">
                        <label for="admin-email">Email professionnel</label>
                        <input type="email" id="admin-email" required>
                    </div>
                    <div class="form-group">
                        <label for="admin-tel">Téléphone</label>
                        <input type="tel" id="admin-tel">
                    </div>
                    <div class="form-group">
                        <label for="admin-role">Rôle administrateur</label>
                        <select id="admin-role" required>
                            <option value="">Sélectionner un rôle</option>
                            <option value="super">Super administrateur</option>
                            <option value="gestion">Gestionnaire utilisateurs</option>
                            <option value="support">Support technique</option>
                            <option value="content">Gestionnaire de contenu</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="admin-departement">Département</label>
                        <input type="text" id="admin-departement">
                    </div>
                    <div class="form-group full-width">
                        <label for="admin-permissions">Permissions spéciales</label>
                        <textarea id="admin-permissions" rows="2"></textarea>
                    </div>
                    <div class="form-group full-width">
                        <div class="checkbox-group">
                            <input type="checkbox" id="admin-notify">
                            <label for="admin-notify">Envoyer un email de bienvenue avec les informations de connexion</label>
                        </div>
                    </div>
                    <div class="form-group full-width">
                        <button class="btn-admin"><i class="fas fa-user-shield"></i> Enregistrer l'administrateur</button>
                    </div>
                </div>
            </div>