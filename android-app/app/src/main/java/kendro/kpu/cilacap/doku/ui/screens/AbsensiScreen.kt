package kendro.kpu.cilacap.doku.ui.screens

import android.Manifest
import android.annotation.SuppressLint
import android.content.pm.PackageManager
import android.graphics.Bitmap
import android.os.Build
import android.util.Base64
import androidx.activity.compose.rememberLauncherForActivityResult
import androidx.activity.result.contract.ActivityResultContracts
import androidx.compose.foundation.Image
import androidx.compose.foundation.layout.*
import androidx.compose.foundation.lazy.LazyColumn
import androidx.compose.foundation.lazy.items
import androidx.compose.material.icons.Icons
import androidx.compose.material.icons.automirrored.filled.ArrowBack
import androidx.compose.material.icons.filled.CameraAlt
import androidx.compose.material.icons.filled.MyLocation
import androidx.compose.material3.*
import androidx.compose.runtime.*
import androidx.compose.ui.Modifier
import androidx.compose.ui.graphics.asImageBitmap
import androidx.compose.ui.platform.LocalContext
import androidx.compose.ui.text.font.FontWeight
import androidx.compose.ui.unit.dp
import androidx.core.content.ContextCompat
import com.google.android.gms.location.LocationServices
import com.google.android.gms.location.Priority
import kendro.kpu.cilacap.doku.DokuApplication
import kendro.kpu.cilacap.doku.data.remote.*
import kotlinx.coroutines.launch
import java.io.ByteArrayOutputStream

@OptIn(ExperimentalMaterial3Api::class)
@Composable
fun AbsensiScreen(onBack: () -> Unit) {
    val context = LocalContext.current
    val app = context.applicationContext as DokuApplication
    val scope = rememberCoroutineScope()

    var tab by remember { mutableIntStateOf(0) }
    var statusData by remember { mutableStateOf<AbsensiStatusData?>(null) }
    var riwayat by remember { mutableStateOf<List<AbsensiRiwayatItem>>(emptyList()) }
    var lat by remember { mutableStateOf<Double?>(null) }
    var lng by remember { mutableStateOf<Double?>(null) }
    var photoBitmap by remember { mutableStateOf<Bitmap?>(null) }
    var message by remember { mutableStateOf<String?>(null) }
    var loading by remember { mutableStateOf(false) }

    val fusedLocation = remember { LocationServices.getFusedLocationProviderClient(context) }

    @SuppressLint("MissingPermission")
    fun fetchLocation() {
        val granted = ContextCompat.checkSelfPermission(context, Manifest.permission.ACCESS_FINE_LOCATION) == PackageManager.PERMISSION_GRANTED
        if (!granted) return
        fusedLocation.getCurrentLocation(Priority.PRIORITY_HIGH_ACCURACY, null)
            .addOnSuccessListener { loc ->
                if (loc != null) {
                    lat = loc.latitude
                    lng = loc.longitude
                }
            }
    }

    val permLauncher = rememberLauncherForActivityResult(
        ActivityResultContracts.RequestMultiplePermissions()
    ) { perms ->
        if (perms[Manifest.permission.ACCESS_FINE_LOCATION] == true) {
            fetchLocation()
        }
    }

    val cameraLauncher = rememberLauncherForActivityResult(
        ActivityResultContracts.TakePicturePreview()
    ) { bmp ->
        if (bmp != null) photoBitmap = bmp
    }

    fun loadAll() {
        scope.launch {
            loading = true
            runCatching { statusData = app.apiService.getAbsensiStatus(app.sessionManager.getDeviceId()).data }
            runCatching { riwayat = app.apiService.getAbsensiRiwayat().data?.items ?: emptyList() }
            loading = false
        }
    }

    LaunchedEffect(Unit) {
        loadAll()
        permLauncher.launch(arrayOf(Manifest.permission.ACCESS_FINE_LOCATION, Manifest.permission.CAMERA))
    }

    fun submitAbsen(tipe: String) {
        val curLat = lat
        val curLng = lng
        val bmp = photoBitmap
        if (curLat == null || curLng == null) {
            message = "Lokasi GPS belum terbaca. Tekan tombol Perbarui Lokasi."
            return
        }
        if (bmp == null) {
            message = "Silakan ambil foto selfie terlebih dahulu."
            return
        }
        scope.launch {
            loading = true
            message = null
            try {
                val baos = ByteArrayOutputStream()
                bmp.compress(Bitmap.CompressFormat.JPEG, 75, baos)
                val base64 = "data:image/jpeg;base64," + Base64.encodeToString(baos.toByteArray(), Base64.NO_WRAP)

                val res = app.apiService.submitAbsensi(
                    AbsensiSubmitRequest(
                        tipe = tipe,
                        lat = curLat,
                        lng = curLng,
                        deviceId = app.sessionManager.getDeviceId(),
                        foto = base64
                    )
                )
                message = res.message ?: "Berhasil"
                loadAll()
            } catch (e: Exception) {
                message = "Gagal absen: ${e.localizedMessage}"
            } finally {
                loading = false
            }
        }
    }

    Scaffold(
        topBar = {
            TopAppBar(
                title = { Text("Absensi Pegawai") },
                navigationIcon = {
                    IconButton(onClick = onBack) {
                        Icon(Icons.AutoMirrored.Filled.ArrowBack, contentDescription = "Kembali")
                    }
                }
            )
        }
    ) { padding ->
        Column(modifier = Modifier.fillMaxSize().padding(padding)) {
            TabRow(selectedTabIndex = tab) {
                Tab(selected = tab == 0, onClick = { tab = 0 }, text = { Text("Check-In / Out") })
                Tab(selected = tab == 1, onClick = { tab = 1 }, text = { Text("Riwayat Bulan Ini") })
            }

            if (loading) LinearProgressIndicator(modifier = Modifier.fillMaxWidth())

            if (tab == 0) {
                Column(modifier = Modifier.padding(16.dp), verticalArrangement = Arrangement.spacedBy(12.dp)) {
                    val st = statusData
                    if (st != null) {
                        Card(modifier = Modifier.fillMaxWidth()) {
                            Column(modifier = Modifier.padding(14.dp)) {
                                Text("Unit: ${st.unitKerja?.nama ?: "-"}", fontWeight = FontWeight.Bold)
                                Text("Masuk: ${st.jamMasuk ?: "-"} | Pulang: ${st.jamPulang ?: "-"}")
                                Text("Status Perangkat: ${st.deviceStatus}")
                                if (st.deviceStatus == "unregistered") {
                                    Spacer(modifier = Modifier.height(8.dp))
                                    OutlinedButton(onClick = {
                                        scope.launch {
                                            val res = app.apiService.registerDevice(
                                                DeviceRegisterRequest(
                                                    deviceId = app.sessionManager.getDeviceId(),
                                                    userAgent = "Android ${Build.VERSION.RELEASE} ${Build.MODEL}"
                                                )
                                            )
                                            message = res.message
                                            loadAll()
                                        }
                                    }) {
                                        Text("Daftarkan HP Ini")
                                    }
                                }
                            }
                        }
                    }

                    Text("GPS: ${lat ?: "-"}, ${lng ?: "-"}", style = MaterialTheme.typography.bodySmall)

                    Row(horizontalArrangement = Arrangement.spacedBy(8.dp)) {
                        OutlinedButton(onClick = { fetchLocation() }, modifier = Modifier.weight(1f)) {
                            Icon(Icons.Default.MyLocation, contentDescription = null)
                            Spacer(modifier = Modifier.width(6.dp))
                            Text("Perbarui GPS")
                        }
                        OutlinedButton(onClick = { cameraLauncher.launch(null) }, modifier = Modifier.weight(1f)) {
                            Icon(Icons.Default.CameraAlt, contentDescription = null)
                            Spacer(modifier = Modifier.width(6.dp))
                            Text("Ambil Foto")
                        }
                    }

                    if (photoBitmap != null) {
                        Image(
                            bitmap = photoBitmap!!.asImageBitmap(),
                            contentDescription = "Foto Absen",
                            modifier = Modifier.fillMaxWidth().height(180.dp)
                        )
                    }

                    if (message != null) {
                        Text(message!!, color = MaterialTheme.colorScheme.primary, fontWeight = FontWeight.Medium)
                    }

                    Row(horizontalArrangement = Arrangement.spacedBy(10.dp), modifier = Modifier.fillMaxWidth()) {
                        Button(
                            onClick = { submitAbsen("masuk") },
                            enabled = !loading && (statusData?.sudahMasuk != true),
                            modifier = Modifier.weight(1f)
                        ) {
                            Text("Absen Masuk")
                        }
                        Button(
                            onClick = { submitAbsen("pulang") },
                            enabled = !loading && (statusData?.sudahMasuk == true) && (statusData?.sudahPulang != true),
                            modifier = Modifier.weight(1f)
                        ) {
                            Text("Absen Pulang")
                        }
                    }
                }
            } else {
                LazyColumn(contentPadding = PaddingValues(16.dp), verticalArrangement = Arrangement.spacedBy(8.dp)) {
                    items(riwayat) { item ->
                        Card(modifier = Modifier.fillMaxWidth()) {
                            Column(modifier = Modifier.padding(12.dp)) {
                                Text(item.tanggal, fontWeight = FontWeight.Bold)
                                Text("Masuk: ${item.jamMasuk ?: "-"} (${item.statusMasuk ?: "-"}) | Pulang: ${item.jamPulang ?: "-"}")
                            }
                        }
                    }
                }
            }
        }
    }
}
