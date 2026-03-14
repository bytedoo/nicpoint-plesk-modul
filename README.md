# NICPOINT Plesk Registrar Extension

![NICPOINT Logo](logo.png)

Official Plesk registrar extension for **NICPOINT.ba**. This extension allows hosting providers and server administrators to automate the registration, renewal, and management of **.BA** domains directly through the Plesk Control Panel.

---

## 🌍 Overview / Pregled

| English | Bosnian |
| :--- | :--- |
| This extension provides a seamless integration between Plesk and the NICPOINT API, supporting all core domain lifecycle operations with a user-friendly management interface. | Ova ekstenzija omogućava besprijekornu integraciju između Plesk panela i NICPOINT API-ja, podržavajući sve ključne operacije životnog ciklusa domene uz intuitivan interfejs za upravljanje. |

## ✨ Features / Mogućnosti

- **Seamless Plesk Integration**: Native management within the "Extensions" section.
- **Real-time Domain Status**: Instant feedback on domain availability and status.
- **Automated Lifecycle**: Registration and renewal automation via NICPOINT API.
- **Nameserver Management**: Update nameservers directly from the panel.
- **Environment Toggle**: Switch between Production and Sandbox (Test) environments via settings.
- **Multilingual Support**: Fully localized in English and Bosnian.

---

## 📥 Downloads / Preuzimanja

| Version / Verzija | Download Link / Link za preuzimanje |
| :--- | :--- |
| **Official Extension** | [nicpoint-plesk.zip](https://nicpoint.ba/assets/downloads/nicpoint-plesk.zip) |

---

## 🚀 Installation / Instalacija

### 1. Download
Download the latest `nicpoint-plesk.zip` from the link above or build it from the source.

### 2. Upload to Plesk
1. Log in to your **Plesk Administrator Panel**.
2. Go to **Extensions** in the left sidebar.
3. Click the **Upload Extension** button.
4. Select the downloaded `nicpoint-plesk.zip` file.

### 3. Configure
1. Once installed, find the **NICPOINT.BA Registrar** extension.
2. Go to the extension settings.
3. Enter your **Username** and **Password** provided by the NICPOINT team.
4. Use the **Test Mode** toggle if you are working in the Sandbox environment.

---

## 🛠 Branch Strategy / Struktura Grana

Following the CI/CD best practices for this repository:
- **`main`**: Production-ready code. Always stable.
- **`develop`**: Development and testing. Used for verifying new features against the Sandbox API.

---

## ⚖️ License / Licenca

This project is licensed under the **MIT License**. See the `LICENSE` file for details.

---

&copy; 2026 [NICPOINT.ba](https://nicpoint.ba) by [BYTEDOO](https://byte.ba).
