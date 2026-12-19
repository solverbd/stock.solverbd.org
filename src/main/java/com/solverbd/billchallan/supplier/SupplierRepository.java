package com.solverbd.billchallan.supplier;

import org.springframework.data.domain.Page;
import org.springframework.data.domain.Pageable;
import org.springframework.data.jpa.repository.JpaRepository;
import org.springframework.data.jpa.repository.Query;
import org.springframework.data.repository.query.Param;

import java.util.List;
import java.util.Optional;

public interface SupplierRepository extends JpaRepository<Supplier, Long> {

    @Query("""
            select s from Supplier s
            where (:search is null or lower(s.name) like lower(concat('%', :search, '%'))
                or lower(s.code) like lower(concat('%', :search, '%'))
                or lower(coalesce(s.phone,'')) like lower(concat('%', :search, '%')))
            and (:active is null or s.isActive = :active)
            order by s.name asc
            """)
    Page<Supplier> search(@Param("search") String search, @Param("active") Boolean active, Pageable pageable);

    List<Supplier> findAllByIsActiveTrueOrderByNameAsc();
    Optional<Supplier> findByCodeIgnoreCase(String code);
    boolean existsByCodeIgnoreCase(String code);
    boolean existsByCodeIgnoreCaseAndIdNot(String code, Long id);
}
