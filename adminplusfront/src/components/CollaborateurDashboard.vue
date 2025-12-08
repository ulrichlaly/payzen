<template>
  <div class="min-h-screen bg-gradient-to-br from-gray-50 to-blue-50">
    <div class="max-w-7xl mx-auto p-6 space-y-6">
      <!-- Header Hero Section (identique à l'admin) -->
      <div
        class="bg-gradient-to-r from-purple-600 via-indigo-600 to-blue-600 rounded-3xl p-8 text-white shadow-2xl relative overflow-hidden"
      >
        <!-- Decorative circles -->
        <div
          class="absolute top-0 right-0 w-64 h-64 bg-white/10 rounded-full -mr-32 -mt-32"
        ></div>
        <div
          class="absolute bottom-0 left-0 w-48 h-48 bg-white/10 rounded-full -ml-24 -mb-24"
        ></div>

<<<<<<< HEAD
        <div class="relative z-10 flex items-center justify-between flex-wrap gap-6">
=======
        <div
          class="relative z-10 flex items-center justify-between flex-wrap gap-6"
        >
>>>>>>> 5ccc715638fcaee2066b54e338d77c13d63e8ec0
          <div class="flex items-center gap-6">
            <div
              class="w-24 h-24 bg-white/20 backdrop-blur-xl rounded-2xl flex items-center justify-center text-3xl font-black border-4 border-white/40 shadow-lg"
            >
              {{ userInitials }}
            </div>
            <div>
              <p class="text-sm text-white/80 mb-1">Bienvenue</p>
              <h1 class="text-4xl font-black mb-2">{{ user?.fullname }}</h1>
              <p class="text-blue-100 flex items-center gap-2">
<<<<<<< HEAD
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
=======
                <svg
                  class="w-4 h-4"
                  fill="none"
                  stroke="currentColor"
                  viewBox="0 0 24 24"
                >
>>>>>>> 5ccc715638fcaee2066b54e338d77c13d63e8ec0
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"
                  />
                </svg>
                {{ user?.email }}
              </p>
            </div>
          </div>

          <!-- Collaborateur Badge & Notifications -->
          <div class="flex items-center gap-3">
            <span
              class="px-6 py-3 bg-gradient-to-r from-blue-500 to-cyan-500 text-white rounded-xl font-bold text-sm shadow-lg"
            >
              Collaborateur
            </span>
            <!-- 🔔 Composant NotificationBell avec z-index élevé -->
            <div class="relative z-50">
              <NotificationBell />
            </div>
            <!-- <button
<<<<<<< HEAD
              @click="showCongeModal = true"
              class="px-6 py-3 bg-white text-blue-600 rounded-xl font-bold hover:bg-blue-50 transition-all shadow-lg hover:shadow-xl transform hover:-translate-y-1"
            >
              + Demander un congé
            </button> -->
=======
  @click="showCongeModal = true"
  class="px-6 py-3 bg-white text-blue-600 rounded-xl font-bold hover:bg-blue-50 transition-all shadow-lg hover:shadow-xl transform hover:-translate-y-1"
  >
  + Demander un congé
  </button> -->
>>>>>>> 5ccc715638fcaee2066b54e338d77c13d63e8ec0
          </div>
        </div>
      </div>

      <!-- Stats Cards Grid (même style que l'admin) -->
      <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
        <!-- Solde de congés -->
        <div
          class="bg-white rounded-2xl shadow-lg p-6 hover:shadow-xl transition-all border-l-4 border-green-500"
        >
          <div class="flex items-center justify-between mb-4">
            <div
              class="w-14 h-14 bg-gradient-to-br from-green-400 to-green-600 rounded-xl flex items-center justify-center shadow-lg"
            >
              <svg
                class="w-7 h-7 text-white"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"
                />
              </svg>
            </div>
            <span class="text-4xl font-black text-green-600">{{
              stats.solde_conges || 0
            }}</span>
          </div>
          <h3 class="text-gray-700 font-bold text-lg">Solde de congés</h3>
          <p class="text-sm text-gray-500">Jours disponibles</p>
        </div>

        <!-- Congés en attente -->
        <div
          class="bg-white rounded-2xl shadow-lg p-6 hover:shadow-xl transition-all border-l-4 border-orange-500"
        >
          <div class="flex items-center justify-between mb-4">
            <div
              class="w-14 h-14 bg-gradient-to-br from-orange-400 to-orange-600 rounded-xl flex items-center justify-center shadow-lg"
            >
              <svg
                class="w-7 h-7 text-white"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"
                />
              </svg>
            </div>
            <span class="text-4xl font-black text-orange-600">{{
              stats.conges_en_attente || 0
            }}</span>
          </div>
          <h3 class="text-gray-700 font-bold text-lg">Congés en attente</h3>
          <p class="text-sm text-gray-500">Demandes à valider</p>
        </div>

        <!-- Bulletins de paie -->
        <div
          class="bg-white rounded-2xl shadow-lg p-6 hover:shadow-xl transition-all border-l-4 border-blue-500"
        >
          <div class="flex items-center justify-between mb-4">
            <div
              class="w-14 h-14 bg-gradient-to-br from-blue-400 to-blue-600 rounded-xl flex items-center justify-center shadow-lg"
            >
              <svg
                class="w-7 h-7 text-white"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"
                />
              </svg>
            </div>
            <span class="text-4xl font-black text-blue-600">{{
              stats.paies_count || 0
            }}</span>
          </div>
          <h3 class="text-gray-700 font-bold text-lg">Bulletins de paie</h3>
          <p class="text-sm text-gray-500">Documents disponibles</p>
        </div>
      </div>

      <!-- Actions rapides (adapté pour collaborateur) -->
      <div class="bg-white rounded-2xl shadow-lg p-6">
<<<<<<< HEAD
        <h2 class="text-2xl font-black text-gray-900 mb-6 flex items-center gap-3">
          <div class="w-10 h-10 bg-purple-100 rounded-xl flex items-center justify-center">
            <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
=======
        <h2
          class="text-2xl font-black text-gray-900 mb-6 flex items-center gap-3"
        >
          <div
            class="w-10 h-10 bg-purple-100 rounded-xl flex items-center justify-center"
          >
            <svg
              class="w-5 h-5 text-purple-600"
              fill="none"
              stroke="currentColor"
              viewBox="0 0 24 24"
            >
>>>>>>> 5ccc715638fcaee2066b54e338d77c13d63e8ec0
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M13 10V3L4 14h7v7l9-11h-7z"
              />
            </svg>
          </div>
          Actions rapides
        </h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
          <button
            @click="showCongeModal = true"
            class="flex flex-col items-center gap-3 p-6 bg-gradient-to-br from-green-50 to-green-100 rounded-xl hover:shadow-lg transition-all group border border-green-200 cursor-pointer"
          >
            <div
              class="w-14 h-14 bg-green-600 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform shadow-md"
            >
<<<<<<< HEAD
              <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
=======
              <svg
                class="w-7 h-7 text-white"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
              >
>>>>>>> 5ccc715638fcaee2066b54e338d77c13d63e8ec0
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M12 4v16m8-8H4"
                />
              </svg>
            </div>
<<<<<<< HEAD
            <p class="text-sm font-bold text-gray-700 group-hover:text-green-600 text-center">
=======
            <p
              class="text-sm font-bold text-gray-700 group-hover:text-green-600 text-center"
            >
>>>>>>> 5ccc715638fcaee2066b54e338d77c13d63e8ec0
              Demander congé
            </p>
          </button>

          <button
            @click="goToBulletins"
            class="flex flex-col items-center gap-3 p-6 bg-gradient-to-br from-blue-50 to-blue-100 rounded-xl hover:shadow-lg transition-all group border border-blue-200 cursor-pointer"
          >
            <div
              class="w-14 h-14 bg-blue-600 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform shadow-md"
            >
<<<<<<< HEAD
              <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
=======
              <svg
                class="w-7 h-7 text-white"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
              >
>>>>>>> 5ccc715638fcaee2066b54e338d77c13d63e8ec0
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"
                />
              </svg>
            </div>
<<<<<<< HEAD
            <p class="text-sm font-bold text-gray-700 group-hover:text-blue-600 text-center">
=======
            <p
              class="text-sm font-bold text-gray-700 group-hover:text-blue-600 text-center"
            >
>>>>>>> 5ccc715638fcaee2066b54e338d77c13d63e8ec0
              Mes bulletins
            </p>
          </button>

          <button
            @click="goToHistorique"
            class="flex flex-col items-center gap-3 p-6 bg-gradient-to-br from-purple-50 to-purple-100 rounded-xl hover:shadow-lg transition-all group border border-purple-200 cursor-pointer"
          >
            <div
              class="w-14 h-14 bg-purple-600 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform shadow-md"
            >
<<<<<<< HEAD
              <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
=======
              <svg
                class="w-7 h-7 text-white"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
              >
>>>>>>> 5ccc715638fcaee2066b54e338d77c13d63e8ec0
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"
                />
              </svg>
            </div>
<<<<<<< HEAD
            <p class="text-sm font-bold text-gray-700 group-hover:text-purple-600 text-center">
=======
            <p
              class="text-sm font-bold text-gray-700 group-hover:text-purple-600 text-center"
            >
>>>>>>> 5ccc715638fcaee2066b54e338d77c13d63e8ec0
              Historique congés
            </p>
          </button>

          <button
            @click="downloadAllBulletins"
            class="flex flex-col items-center gap-3 p-6 bg-gradient-to-br from-cyan-50 to-cyan-100 rounded-xl hover:shadow-lg transition-all group border border-cyan-200 cursor-pointer"
          >
            <div
              class="w-14 h-14 bg-cyan-600 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform shadow-md"
            >
<<<<<<< HEAD
              <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
=======
              <svg
                class="w-7 h-7 text-white"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
              >
>>>>>>> 5ccc715638fcaee2066b54e338d77c13d63e8ec0
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"
                />
              </svg>
            </div>
<<<<<<< HEAD
            <p class="text-sm font-bold text-gray-700 group-hover:text-cyan-600 text-center">
=======
            <p
              class="text-sm font-bold text-gray-700 group-hover:text-cyan-600 text-center"
            >
>>>>>>> 5ccc715638fcaee2066b54e338d77c13d63e8ec0
              Télécharger tout
            </p>
          </button>
        </div>
      </div>

      <!-- Main Content Grid (identique au style admin) -->
      <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">
        <!-- Vue d'ensemble -->
        <div class="bg-white rounded-2xl shadow-lg p-6">
<<<<<<< HEAD
          <h2 class="text-2xl font-black text-gray-900 mb-6 flex items-center gap-3">
            <div class="w-10 h-10 bg-blue-100 rounded-xl flex items-center justify-center">
              <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
=======
          <h2
            class="text-2xl font-black text-gray-900 mb-6 flex items-center gap-3"
          >
            <div
              class="w-10 h-10 bg-blue-100 rounded-xl flex items-center justify-center"
            >
              <svg
                class="w-5 h-5 text-blue-600"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
              >
>>>>>>> 5ccc715638fcaee2066b54e338d77c13d63e8ec0
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"
                />
              </svg>
            </div>
            Vue d'ensemble
          </h2>
          <div class="space-y-3">
            <div
              class="flex items-center justify-between p-5 bg-gradient-to-r from-blue-50 to-purple-50 rounded-xl"
            >
<<<<<<< HEAD
              <span class="text-sm font-semibold text-gray-700">Solde congés restant</span>
              <span class="text-2xl font-black text-blue-600">{{ stats.solde_conges || 0 }} jours</span>
=======
              <span class="text-sm font-semibold text-gray-700"
                >Solde congés restant</span
              >
              <span class="text-2xl font-black text-blue-600"
                >{{ stats.solde_conges || 0 }} jours</span
              >
>>>>>>> 5ccc715638fcaee2066b54e338d77c13d63e8ec0
            </div>
            <div
              class="flex items-center justify-between p-5 bg-gradient-to-r from-green-50 to-blue-50 rounded-xl"
            >
<<<<<<< HEAD
              <span class="text-sm font-semibold text-gray-700">Demandes en attente</span>
              <span class="font-bold text-green-700">{{ stats.conges_en_attente || 0 }}</span>
=======
              <span class="text-sm font-semibold text-gray-700"
                >Demandes en attente</span
              >
              <span class="font-bold text-green-700">{{
                stats.conges_en_attente || 0
              }}</span>
>>>>>>> 5ccc715638fcaee2066b54e338d77c13d63e8ec0
            </div>
            <div
              class="flex items-center justify-between p-5 bg-gradient-to-r from-orange-50 to-red-50 rounded-xl"
            >
<<<<<<< HEAD
              <span class="text-sm font-semibold text-gray-700">Bulletins disponibles</span>
              <span class="text-2xl font-black text-orange-700">{{ stats.paies_count || 0 }}</span>
=======
              <span class="text-sm font-semibold text-gray-700"
                >Bulletins disponibles</span
              >
              <span class="text-2xl font-black text-orange-700">{{
                stats.paies_count || 0
              }}</span>
>>>>>>> 5ccc715638fcaee2066b54e338d77c13d63e8ec0
            </div>
          </div>
        </div>

        <!-- Bulletins récents -->
        <div class="bg-white rounded-2xl shadow-lg p-6">
          <div class="flex items-center justify-between mb-6">
<<<<<<< HEAD
            <h2 class="text-2xl font-black text-gray-900 flex items-center gap-3">
              <div class="w-10 h-10 bg-green-100 rounded-xl flex items-center justify-center">
                <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
=======
            <h2
              class="text-2xl font-black text-gray-900 flex items-center gap-3"
            >
              <div
                class="w-10 h-10 bg-green-100 rounded-xl flex items-center justify-center"
              >
                <svg
                  class="w-5 h-5 text-green-600"
                  fill="none"
                  stroke="currentColor"
                  viewBox="0 0 24 24"
                >
>>>>>>> 5ccc715638fcaee2066b54e338d77c13d63e8ec0
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"
                  />
                </svg>
              </div>
              Bulletins récents
            </h2>
            <button
              @click="goToBulletins"
              class="text-blue-600 hover:text-blue-700 font-semibold text-sm flex items-center gap-2"
            >
              Voir tout
<<<<<<< HEAD
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
=======
              <svg
                class="w-4 h-4"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M9 5l7 7-7 7"
                />
>>>>>>> 5ccc715638fcaee2066b54e338d77c13d63e8ec0
              </svg>
            </button>
          </div>

          <div v-if="loading" class="text-center py-8">
<<<<<<< HEAD
            <div class="inline-block animate-spin rounded-full h-8 w-8 border-4 border-blue-600 border-t-transparent"></div>
            <p class="text-gray-500 mt-2">Chargement...</p>
          </div>

          <div v-else-if="recentBulletins.length === 0" class="text-center py-8 text-gray-500">
            <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
=======
            <div
              class="inline-block animate-spin rounded-full h-8 w-8 border-4 border-blue-600 border-t-transparent"
            ></div>
            <p class="text-gray-500 mt-2">Chargement...</p>
          </div>

          <div
            v-else-if="recentBulletins.length === 0"
            class="text-center py-8 text-gray-500"
          >
            <svg
              class="w-16 h-16 mx-auto text-gray-300 mb-4"
              fill="none"
              stroke="currentColor"
              viewBox="0 0 24 24"
            >
>>>>>>> 5ccc715638fcaee2066b54e338d77c13d63e8ec0
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"
              />
            </svg>
            <p>Aucun bulletin de paie disponible</p>
          </div>

          <div v-else class="space-y-3">
            <div
              v-for="bulletin in recentBulletins"
              :key="bulletin.id"
              class="flex items-center justify-between p-5 bg-gradient-to-r from-blue-50 to-cyan-50 rounded-xl hover:shadow-md transition-all"
            >
              <div class="flex items-center gap-4">
<<<<<<< HEAD
                <div class="w-10 h-10 bg-blue-600 rounded-lg flex items-center justify-center">
                  <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
=======
                <div
                  class="w-10 h-10 bg-blue-600 rounded-lg flex items-center justify-center"
                >
                  <svg
                    class="w-5 h-5 text-white"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                  >
>>>>>>> 5ccc715638fcaee2066b54e338d77c13d63e8ec0
                    <path
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2"
                      d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"
                    />
                  </svg>
                </div>
                <div>
<<<<<<< HEAD
                  <p class="font-semibold text-gray-900">Période: {{ bulletin.periode }}</p>
                  <p class="text-sm text-gray-500">Net à payer: {{ formatMontant(bulletin.net) }}</p>
=======
                  <p class="font-semibold text-gray-900">
                    Période: {{ bulletin.periode }}
                  </p>
                  <p class="text-sm text-gray-500">
                    Net à payer: {{ formatMontant(bulletin.net) }}
                  </p>
>>>>>>> 5ccc715638fcaee2066b54e338d77c13d63e8ec0
                </div>
              </div>
              <button
                @click="downloadBulletin(bulletin)"
                class="text-blue-600 hover:text-blue-700 p-2 hover:bg-blue-50 rounded-lg transition-colors"
              >
<<<<<<< HEAD
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
=======
                <svg
                  class="w-5 h-5"
                  fill="none"
                  stroke="currentColor"
                  viewBox="0 0 24 24"
                >
>>>>>>> 5ccc715638fcaee2066b54e338d77c13d63e8ec0
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"
                  />
                </svg>
              </button>
            </div>
          </div>
        </div>
      </div>

      <!-- Section Congés récents -->
      <div class="bg-white rounded-2xl shadow-lg p-6">
        <div class="flex items-center justify-between mb-6">
          <h2 class="text-2xl font-black text-gray-900 flex items-center gap-3">
<<<<<<< HEAD
            <div class="w-10 h-10 bg-purple-100 rounded-xl flex items-center justify-center">
              <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
=======
            <div
              class="w-10 h-10 bg-purple-100 rounded-xl flex items-center justify-center"
            >
              <svg
                class="w-5 h-5 text-purple-600"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
              >
>>>>>>> 5ccc715638fcaee2066b54e338d77c13d63e8ec0
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"
                />
              </svg>
            </div>
            Demandes de congés récentes
          </h2>
          <button
            @click="goToHistorique"
            class="text-blue-600 hover:text-blue-700 font-semibold text-sm flex items-center gap-2"
          >
            Voir tout
<<<<<<< HEAD
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
=======
            <svg
              class="w-4 h-4"
              fill="none"
              stroke="currentColor"
              viewBox="0 0 24 24"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M9 5l7 7-7 7"
              />
>>>>>>> 5ccc715638fcaee2066b54e338d77c13d63e8ec0
            </svg>
          </button>
        </div>

        <div v-if="loadingConges" class="text-center py-8">
<<<<<<< HEAD
          <div class="inline-block animate-spin rounded-full h-8 w-8 border-4 border-blue-600 border-t-transparent"></div>
          <p class="text-gray-500 mt-2">Chargement...</p>
        </div>

        <div v-else-if="recentConges.length === 0" class="text-center py-8 text-gray-500">
          <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
=======
          <div
            class="inline-block animate-spin rounded-full h-8 w-8 border-4 border-blue-600 border-t-transparent"
          ></div>
          <p class="text-gray-500 mt-2">Chargement...</p>
        </div>

        <div
          v-else-if="recentConges.length === 0"
          class="text-center py-8 text-gray-500"
        >
          <svg
            class="w-16 h-16 mx-auto text-gray-300 mb-4"
            fill="none"
            stroke="currentColor"
            viewBox="0 0 24 24"
          >
>>>>>>> 5ccc715638fcaee2066b54e338d77c13d63e8ec0
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"
            />
          </svg>
          <p>Aucune demande de congé</p>
        </div>

<<<<<<< HEAD
        <div v-else class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
=======
        <div
          v-else
          class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4"
        >
>>>>>>> 5ccc715638fcaee2066b54e338d77c13d63e8ec0
          <div
            v-for="conge in recentConges"
            :key="conge.id"
            class="bg-gradient-to-br from-gray-50 to-white rounded-xl p-5 border border-gray-200 hover:shadow-md transition-all"
          >
            <div class="flex items-start justify-between mb-3">
              <div>
                <span
                  :class="[
                    'px-3 py-1 rounded-full text-xs font-semibold',
                    conge.statutClass,
                  ]"
                >
                  {{ conge.statutLabel }}
                </span>
              </div>
<<<<<<< HEAD
              <div class="text-2xl font-black text-purple-600">{{ conge.nb_jours }}</div>
=======
              <div class="text-2xl font-black text-purple-600">
                {{ conge.nb_jours }}
              </div>
>>>>>>> 5ccc715638fcaee2066b54e338d77c13d63e8ec0
            </div>
            <h3 class="font-bold text-gray-900 mb-2">{{ conge.type }}</h3>
            <p class="text-sm text-gray-600 mb-4">{{ conge.periode }}</p>
            <div class="flex items-center text-sm text-gray-500">
<<<<<<< HEAD
              <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
=======
              <svg
                class="w-4 h-4 mr-1"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"
                />
>>>>>>> 5ccc715638fcaee2066b54e338d77c13d63e8ec0
              </svg>
              {{ conge.nb_jours }} jours
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Modal de demande de congé -->
    <CongeModal
      :show="showCongeModal"
<<<<<<< HEAD
      :on-close="() => (showCongeModal = false)"
      :on-submit="handleCongeSubmit"
=======
      :collaborator-id="collaboratorInfo?.id"
      :jours-alloues="collaboratorInfo?.jours_conges || 0"
      @close="showCongeModal = false"
      @submit="handleCongeSubmit"
>>>>>>> 5ccc715638fcaee2066b54e338d77c13d63e8ec0
    />
  </div>
</template>

<script setup lang="ts">
import { ref, computed, onMounted } from "vue";
import { useAuthStore } from "../stores/auth";
import { useRouter } from "vue-router";
import CongeModal from "./CongeModal.vue";
import NotificationBell from "./NotificationBell.vue";
import api from "../services/api/axios";
import { useNotificationStore } from "../stores/notifications";

const notificationStore = useNotificationStore();
const authStore = useAuthStore();
const router = useRouter();
const user = authStore.user;

const stats = ref({
  solde_conges: 30,
  conges_en_attente: 0,
  paies_count: 0,
});

const collaboratorInfo = ref<any>(null);
const recentBulletins = ref<any[]>([]);
const recentConges = ref<any[]>([]);
const loading = ref(false);
const loadingConges = ref(false);
const showCongeModal = ref(false);
const error = ref("");

const userInitials = computed(() => {
  if (!user?.fullname) return "NA";
  const parts = user.fullname.split(" ");
  return parts
    .map((p: string) => p[0])
    .join("")
    .toUpperCase()
    .slice(0, 2);
});

// Ajout de la fonction downloadAllBulletins
const downloadAllBulletins = () => {
  alert("Téléchargement de tous les bulletins en cours...");
};

onMounted(async () => {
  await loadDashboardData();
  if (!notificationStore.isListening) {
    notificationStore.listenToNotifications();
  }
});

// Ajout de la fonction downloadAllBulletins
const downloadAllBulletins = () => {
  alert("Téléchargement de tous les bulletins en cours...");
};

onMounted(async () => {
  await loadDashboardData();
});

const loadDashboardData = async () => {
  try {
    console.log("=== CHARGEMENT DASHBOARD COLLABORATEUR ===");

    try {
      const dashResponse = await api.get("/dashboard");
      console.log("Stats dashboard:", dashResponse.data);
      stats.value = dashResponse.data.stats || stats.value;
    } catch (err) {
      console.warn("Erreur chargement stats dashboard:", err);
    }

    const collabResponse = await api.get("/me");
    console.log("Infos utilisateur:", collabResponse.data);
    const userId = collabResponse.data.id;

    try {
      const collaborators = await api.get("/collaborators");
      console.log("Réponse collaborators:", collaborators.data);

      const collabData = Array.isArray(collaborators.data)
        ? collaborators.data
        : collaborators.data.data || [];

      console.log("Liste collaborateurs:", collabData);

      const myCollab = collabData.find((c: any) => c.user_id === userId);
      console.log("Mon profil collaborateur:", myCollab);

      if (myCollab) {
        collaboratorInfo.value = myCollab;
        await loadBulletins(myCollab.id);
        await loadConges(myCollab.id);
      } else {
        console.error("Profil collaborateur non trouvé pour user_id:", userId);
        error.value =
          "Votre profil collaborateur n'est pas encore créé. Veuillez contacter l'administrateur.";
      }
    } catch (err: any) {
      console.error("Erreur chargement profil collaborateur:", err);
      if (err.response?.status === 404) {
        error.value =
          "Votre profil collaborateur n'existe pas. Veuillez contacter l'administrateur.";
      } else {
        error.value = "Erreur lors du chargement de votre profil.";
      }
    }
  } catch (error) {
    console.error("Erreur chargement dashboard:", error);
  }
};

const loadBulletins = async (collaboratorId: number) => {
  loading.value = true;
  try {
    console.log("Chargement bulletins pour collaborator_id:", collaboratorId);
    const response = await api.get(`/collaborators/${collaboratorId}/paies`);
    console.log("Bulletins reçus:", response.data);

    const data = Array.isArray(response.data)
      ? response.data
      : response.data.historique || [];
    recentBulletins.value = data.slice(0, 3).map((p: any) => ({
      id: p.id,
      periode: `${p.mois}/${p.annee}`,
      net: parseFloat(p.net_a_payer || 0),
    }));

    stats.value.paies_count = data.length;
  } catch (error) {
    console.error("Erreur chargement bulletins:", error);
  } finally {
    loading.value = false;
  }
};

const loadConges = async (collaboratorId: number) => {
  loadingConges.value = true;
  try {
    console.log("Chargement congés pour collaborator_id:", collaboratorId);
    const response = await api.get(`/collaborators/${collaboratorId}/conges`);
    console.log("Congés reçus:", response.data);

    const data = Array.isArray(response.data)
      ? response.data
      : response.data.historique || [];
    recentConges.value = data.slice(0, 3).map((c: any) => ({
      id: c.id,
      periode: `${formatDate(c.date_debut)} - ${formatDate(c.date_fin)}`,
      nb_jours: c.nb_jours,
      type: getTypeLabel(c.type),
      statut: c.statut,
      statutLabel: getStatutLabel(c.statut),
      statutClass: getStatutClass(c.statut),
    }));

    stats.value.conges_en_attente = data.filter(
      (c: any) => c.statut === "en_attente"
    ).length;
  } catch (error) {
    console.error("Erreur chargement congés:", error);
  } finally {
    loadingConges.value = false;
  }
};

const handleCongeSubmit = async (data: any) => {
  if (!collaboratorInfo.value?.id) {
    alert(
      "Votre profil collaborateur n'est pas disponible. Veuillez contacter l'administrateur."
    );
    return;
  }

  try {
    await api.post("/conges", {
      ...data,
      collaborator_id: collaboratorInfo.value.id,
    });
    showCongeModal.value = false;
    alert("Demande de congé envoyée avec succès !");
    await loadConges(collaboratorInfo.value.id);
  } catch (error) {
    console.error("Erreur:", error);
    alert("Erreur lors de l'envoi de la demande");
  }
};

const goToBulletins = () => {
  router.push("/dashboard/my-bulletins");
};

const goToHistorique = () => {
  router.push("/dashboard/my-leaves");
};

const downloadBulletin = (bulletin: any) => {
  alert(`Téléchargement du bulletin ${bulletin.periode}...`);
};

const formatMontant = (montant: number) => {
  return (
    new Intl.NumberFormat("fr-FR", { minimumFractionDigits: 0 }).format(
      montant
    ) + " FCFA"
  );
};

const formatDate = (dateStr: string) => {
  if (!dateStr) return "N/A";
  const date = new Date(dateStr);
  return date.toLocaleDateString("fr-FR", {
    day: "2-digit",
    month: "short",
    year: "numeric",
  });
};

const getTypeLabel = (type: string) => {
  const labels: Record<string, string> = {
    annuel: "Congé annuel",
    maladie: "Congé maladie",
    maternite: "Congé maternité",
    autre: "Autre",
  };
  return labels[type] || type;
};

const getStatutLabel = (statut: string) => {
  const labels: Record<string, string> = {
    en_attente: "En attente",
    approuvé: "Approuvé",
    refusé: "Refusé",
  };
  return labels[statut] || statut;
};

const getStatutClass = (statut: string) => {
  const classes: Record<string, string> = {
    en_attente: "bg-orange-100 text-orange-700",
    approuvé: "bg-green-100 text-green-700",
    refusé: "bg-red-100 text-red-700",
  };
  return classes[statut] || "bg-gray-100 text-gray-700";
};
</script>

<style scoped>
/* Ajoutez les mêmes animations que l'admin si nécessaire */
@keyframes slideIn {
  from {
    opacity: 0;
    transform: translateY(20px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

.stat-card {
  animation: slideIn 0.5s ease-out;
}
<<<<<<< HEAD
</style>
=======
</style>
>>>>>>> 5ccc715638fcaee2066b54e338d77c13d63e8ec0
