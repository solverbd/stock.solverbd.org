package com.solverbd.billchallan.party;

import org.springframework.data.domain.Page;
import org.springframework.data.domain.Pageable;
import org.springframework.data.jpa.repository.JpaRepository;
import org.springframework.data.jpa.repository.Query;
import org.springframework.data.repository.query.Param;

import java.util.List;
import java.util.Optional;

public interface PartyRepository extends JpaRepository<Party, Long> {

    @Query("""
            select p from Party p
            where (:search is null or lower(p.name) like lower(concat('%', :search, '%'))
                or lower(p.code) like lower(concat('%', :search, '%'))
                or lower(coalesce(p.phone,'')) like lower(concat('%', :search, '%')))
            and (:type is null or p.partyType = :type)
            and (:active is null or p.isActive = :active)
            order by p.name asc
            """)
    Page<Party> search(@Param("search") String search, @Param("type") String type,
                       @Param("active") Boolean active, Pageable pageable);

    long countByIsActiveTrue();

    List<Party> findAllByIsActiveTrueOrderByNameAsc();
    List<Party> findAllByIsActiveTrueAndPartyTypeOrderByNameAsc(String partyType);
    Optional<Party> findByCodeIgnoreCase(String code);
    boolean existsByCodeIgnoreCase(String code);
    boolean existsByCodeIgnoreCaseAndIdNot(String code, Long id);
}
