<template>
  <div
    class="min-h-screen bg-gradient-to-br from-indigo-600 via-purple-600 to-pink-500 animate-gradient flex items-center justify-center p-4"
  >
    <div class="w-full max-w-lg">
      <!-- Login Card -->
      <div
        v-show="!isLoggedIn"
        class="bg-white/95 backdrop-blur-lg rounded-3xl shadow-2xl p-8 fade-in"
      >
        <div class="text-center mb-8">
          <div
            class="w-16 h-16 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-2xl mx-auto mb-4 flex items-center justify-center shadow-lg"
          >
            <svg
              class="w-8 h-8 text-white"
              fill="none"
              stroke="currentColor"
              viewBox="0 0 24 24"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"
              />
            </svg>
          </div>
          <h2 class="text-3xl font-bold text-gray-800 mb-2">Selamat Datang</h2>
          <p class="text-gray-500">Silahkan login untuk mengambil data!</p>
        </div>

        <div class="space-y-5">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2"
              >Username</label
            >
            <input
              v-model="username"
              type="text"
              class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-200 transition-all outline-none"
              @keyup.enter="login"
            />
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2"
              >Password</label
            >
            <input
              v-model="password"
              type="password"
              class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-200 transition-all outline-none"
              @keyup.enter="login"
            />
          </div>

          <button
            @click="login"
            :disabled="loading"
            class="cursor-pointer w-full bg-gradient-to-r from-indigo-600 to-purple-600 text-white py-3 rounded-xl font-semibold shadow-lg hover:shadow-xl hover:scale-105 active:scale-95 transition-all disabled:opacity-50 disabled:cursor-not-allowed"
          >
            <span v-if="!loading">Masuk</span>
            <span v-else class="flex items-center justify-center">
              <svg
                class="animate-spin h-5 w-5 mr-2"
                fill="none"
                viewBox="0 0 24 24"
              >
                <circle
                  class="opacity-25"
                  cx="12"
                  cy="12"
                  r="10"
                  stroke="currentColor"
                  stroke-width="4"
                ></circle>
                <path
                  class="opacity-75"
                  fill="currentColor"
                  d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
                ></path>
              </svg>
              Loading...
            </span>
          </button>
        </div>
      </div>

      <div
        v-show="isLoggedIn"
        class="bg-white/95 backdrop-blur-lg rounded-3xl shadow-2xl p-8 fade-in"
      >
        <div class="text-center mb-6">
          <div
            class="w-16 h-16 bg-gradient-to-br from-green-500 to-emerald-600 rounded-2xl mx-auto mb-4 flex items-center justify-center shadow-lg"
          >
            <svg
              class="w-8 h-8 text-white"
              fill="none"
              stroke="currentColor"
              viewBox="0 0 24 24"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"
              />
            </svg>
          </div>
          <h2 class="text-3xl font-bold text-gray-800 mb-2">Dashboard</h2>
          <p class="text-gray-500">Anda berhasil login, silahkan ambil data!</p>
        </div>

        <div class="space-y-4">
          <button
            @click="getData"
            :disabled="loading"
            class="cursor-pointer w-full bg-gradient-to-r from-blue-600 to-cyan-600 text-white py-3 rounded-xl font-semibold shadow-lg hover:shadow-xl hover:scale-105 active:scale-95 transition-all disabled:opacity-50"
          >
            <span v-if="!loading">Ambil Data</span>
            <span v-else>Loading...</span>
          </button>

          <button
            @click="logout"
            class="cursor-pointer w-full bg-gradient-to-r from-red-500 to-pink-500 text-white py-3 rounded-xl font-semibold shadow-lg hover:shadow-xl hover:scale-105 active:scale-95 transition-all"
          >
            Keluar
          </button>
        </div>

        <div v-if="result" class="mt-6">
          <div class="bg-gray-50 rounded-xl p-4 border border-gray-200">
            <h3 class="text-sm font-semibold text-gray-700 mb-2">Response:</h3>
            <pre
              class="text-xs text-gray-600 overflow-auto max-h-48"
              id="response"
              >{{ JSON.stringify(result, null, 2) }}</pre
            >
          </div>
        </div>
      </div>

      <Transition name="slide-fade">
        <div
          v-if="notification.show"
          :class="[
            'fixed top-4 right-4 px-6 py-4 rounded-xl shadow-2xl text-white font-medium transition-all transform z-50',
            notification.type === 'success'
              ? 'bg-gradient-to-r from-green-500 to-emerald-600'
              : 'bg-gradient-to-r from-red-500 to-pink-500',
          ]"
        >
          {{ notification.message }}
        </div>
      </Transition>
    </div>
  </div>
</template>

<script>
import api from "./services/api";

export default {
  data() {
    return {
      username: "",
      password: "",
      result: null,
      loading: false,
      isLoggedIn: false,
      notification: {
        show: false,
        message: "",
        type: "success",
      },
    };
  },
  mounted() {
    const token = localStorage.getItem("token");
    if (token) {
      this.isLoggedIn = true;
    }
  },
  methods: {
    showNotification(message, type = "success") {
      this.notification = { show: true, message, type };
      setTimeout(() => {
        this.notification.show = false;
      }, 3000);
    },
    async login() {
      if (!this.username || !this.password) {
        this.showNotification("Silahkan isi semua input", "error");
        return;
      }

      this.loading = true;
      try {
        const res = await api.post("/login.php", {
          username: this.username,
          password: this.password,
        });

        localStorage.setItem("token", res.data.token);
        this.isLoggedIn = true;
        this.showNotification("Login berhasil!", "success");
        this.password = "";
      } catch {
        this.showNotification(
          "Login gagal. Username atau password salah!",
          "error"
        );
      } finally {
        this.loading = false;
      }
    },
    async getData() {
      this.loading = true;
      try {
        const res = await api.get("/data.php");
        this.result = res.data;
        this.showNotification(
          "Berhasil mengambil data dari backend!",
          "success"
        );
      } catch (err) {
        this.result = err.response?.data;
        this.showNotification("Gagal mengambil data dari backend!", "error");
      } finally {
        this.loading = false;
      }
    },
    logout() {
      this.isLoggedIn = false;
      this.result = null;
      this.username = "";
      this.password = "";
      localStorage.removeItem("token");
      this.showNotification("Berhasil keluar!", "success");
    },
  },
};
</script>

<style scoped>
@import url("https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap");

* {
  font-family: "Poppins", sans-serif;
}

#response {
  font-family: "Consolas", monospace;
}

@keyframes gradient {
  0% {
    background-position: 0% 50%;
  }
  50% {
    background-position: 100% 50%;
  }
  100% {
    background-position: 0% 50%;
  }
}

.animate-gradient {
  background-size: 200% 200%;
  animation: gradient 8s ease infinite;
}

@keyframes fadeIn {
  from {
    opacity: 0;
    transform: translateY(20px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

.fade-in {
  animation: fadeIn 0.6s ease-out;
}

.slide-fade-enter-active {
  transition: all 0.3s ease-out;
}

.slide-fade-leave-active {
  transition: all 0.3s ease-in;
}

.slide-fade-enter-from {
  transform: translateX(20px);
  opacity: 0;
}

.slide-fade-leave-to {
  transform: translateX(20px);
  opacity: 0;
}
</style>
