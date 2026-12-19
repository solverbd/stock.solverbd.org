package com.solverbd.billchallan.common.service;

import com.solverbd.billchallan.common.exception.BusinessException;
import org.springframework.beans.factory.annotation.Value;
import org.springframework.stereotype.Service;
import org.springframework.web.multipart.MultipartFile;

import java.io.IOException;
import java.nio.file.Files;
import java.nio.file.Path;
import java.nio.file.Paths;
import java.nio.file.StandardCopyOption;
import java.util.Locale;
import java.util.Set;
import java.util.UUID;

/**
 * Stores uploaded work order files and signatures in a configurable local directory.
 */
@Service
public class FileStorageService {

    private static final Set<String> ALLOWED_WORK_ORDER = Set.of("pdf", "png", "jpg", "jpeg", "doc", "docx", "xls", "xlsx");
    private static final Set<String> ALLOWED_IMAGES = Set.of("png", "jpg", "jpeg", "webp");

    private final Path rootDir;

    public FileStorageService(@Value("${app.storage.upload-dir:uploads}") String uploadDir) {
        this.rootDir = Paths.get(uploadDir).toAbsolutePath().normalize();
    }

    public StoredFile storeWorkOrderFile(MultipartFile file) {
        return store(file, "work-orders", ALLOWED_WORK_ORDER, 10L * 1024 * 1024);
    }

    public StoredFile storeSignature(MultipartFile file) {
        return store(file, "signatures", ALLOWED_IMAGES, 2L * 1024 * 1024);
    }

    public StoredFile storeLogo(MultipartFile file) {
        return store(file, "logo", ALLOWED_IMAGES, 2L * 1024 * 1024);
    }

    private StoredFile store(MultipartFile file, String folder, Set<String> allowed, long maxBytes) {
        if (file == null || file.isEmpty()) {
            return null;
        }
        if (file.getSize() > maxBytes) {
            throw new BusinessException("FILE_TOO_LARGE", "File is too large. Maximum allowed size is " + (maxBytes / (1024 * 1024)) + " MB.");
        }
        String original = file.getOriginalFilename() == null ? "file" : Paths.get(file.getOriginalFilename()).getFileName().toString();
        String extension = extensionOf(original);
        if (!allowed.contains(extension)) {
            throw new BusinessException("UNSUPPORTED_FILE", "Unsupported file type: ." + extension);
        }
        String storedName = UUID.randomUUID() + "." + extension;
        try {
            Path targetDir = rootDir.resolve(folder);
            Files.createDirectories(targetDir);
            Path target = targetDir.resolve(storedName);
            try (var in = file.getInputStream()) {
                Files.copy(in, target, StandardCopyOption.REPLACE_EXISTING);
            }
            return new StoredFile(folder + "/" + storedName, original);
        } catch (IOException e) {
            throw new BusinessException("FILE_STORAGE_ERROR", "Unable to store the uploaded file.");
        }
    }

    public Path resolve(String relativePath) {
        if (relativePath == null || relativePath.contains("..")) {
            return null;
        }
        Path p = rootDir.resolve(relativePath).normalize();
        return p.startsWith(rootDir) ? p : null;
    }

    private String extensionOf(String name) {
        int idx = name.lastIndexOf('.');
        if (idx < 0 || idx == name.length() - 1) {
            return "";
        }
        return name.substring(idx + 1).toLowerCase(Locale.ROOT);
    }

    public record StoredFile(String relativePath, String originalName) {
    }
}
