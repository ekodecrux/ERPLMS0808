package com.erp.service;

import com.erp.entity.LiveClass;
import com.erp.repository.LiveClassRepository;
import org.springframework.beans.factory.annotation.Autowired;
import org.springframework.stereotype.Service;
import java.util.List;
import java.util.UUID;

@Service
public class LiveClassService {
    @Autowired
    private LiveClassRepository liveClassRepository;

    public List<LiveClass> getAllLiveClasses(Long schoolId) {
        return liveClassRepository.findBySchoolId(schoolId);
    }

    public LiveClass createLiveClass(LiveClass liveClass) {
        if ("GMEET".equalsIgnoreCase(liveClass.getPlatform()) || "Google Meet".equalsIgnoreCase(liveClass.getPlatform())) {
            liveClass.setMeetingUrl("https://meet.google.com/" + generateMeetCode());
        } else if ("ZOOM".equalsIgnoreCase(liveClass.getPlatform())) {
            liveClass.setMeetingUrl("https://zoom.us/j/" + UUID.randomUUID().toString().substring(0, 10));
        }
        
        // Handle Recording Storage Logic
        if ("CLOUD".equalsIgnoreCase(liveClass.getStorageType()) || "Cloud Storage".equalsIgnoreCase(liveClass.getStorageType())) {
            liveClass.setRecordingUrl("https://storage.expertlms.in/recordings/" + UUID.randomUUID().toString());
        } else {
            liveClass.setRecordingUrl("CLIENT_LOCAL");
        }
        
        liveClass.setStatus("SCHEDULED");
        return liveClassRepository.save(liveClass);
    }

    public LiveClass updateLiveClass(LiveClass liveClass) {
        return liveClassRepository.save(liveClass);
    }

    public void deleteLiveClass(Long id) {
        liveClassRepository.deleteById(id);
    }

    private String generateMeetCode() {
        String chars = "abcdefghijklmnopqrstuvwxyz";
        StringBuilder code = new StringBuilder();
        for (int i = 0; i < 3; i++) code.append(chars.charAt((int) (Math.random() * 26)));
        code.append("-");
        for (int i = 0; i < 4; i++) code.append(chars.charAt((int) (Math.random() * 26)));
        code.append("-");
        for (int i = 0; i < 3; i++) code.append(chars.charAt((int) (Math.random() * 26)));
        return code.toString();
    }
}
