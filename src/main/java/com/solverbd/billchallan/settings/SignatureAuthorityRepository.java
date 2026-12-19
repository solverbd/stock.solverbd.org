package com.solverbd.billchallan.settings;

import org.springframework.data.domain.Page;
import org.springframework.data.domain.Pageable;
import org.springframework.data.jpa.repository.JpaRepository;
import org.springframework.data.jpa.repository.Query;
import org.springframework.data.repository.query.Param;

import java.util.List;

public interface SignatureAuthorityRepository extends JpaRepository<SignatureAuthority, Long> {

    List<SignatureAuthority> findAllByIsActiveTrueOrderByDisplayOrderAscNameAsc();

    List<SignatureAuthority> findAllByIsActiveTrueAndAuthorityTypeOrderByDisplayOrderAscNameAsc(String authorityType);

    @Query("""
            select s from SignatureAuthority s
            where (:search is null or lower(s.name) like lower(concat('%', :search, '%'))
                or lower(s.designation) like lower(concat('%', :search, '%')))
            and (:type is null or s.authorityType = :type)
            and (:active is null or s.isActive = :active)
            order by s.displayOrder asc, s.name asc
            """)
    Page<SignatureAuthority> search(@Param("search") String search, @Param("type") String type,
                                    @Param("active") Boolean active, Pageable pageable);
}
